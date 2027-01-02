<?php
/**
 * Lo ocupado en Google Calendar, para descontarlo de los huecos de clase.
 *
 * Se lee la dirección secreta en formato iCal de cada calendario: solo lectura y sin claves de Google.
 * De cada evento se guardan el principio y el final, nunca el título. Cuenta lo que en Google está como
 * «No disponible»; lo marcado como «Disponible», lo cancelado y lo rechazado no ocupan.
 *
 * @package Animatek
 */

defined( 'ABSPATH' ) || exit;

const ANIMATEK_CALENDARIO_RAIZ = 'https://calendar.google.com/calendar/ical/';

/** Las direcciones válidas, una por línea. */
function animatek_calendario_direcciones( string $texto ): array {
    $lineas = array_map( 'trim', preg_split( '/\R/', $texto ) );
    return array_values( array_unique( array_filter( $lineas, static fn( $l ) => str_starts_with( $l, ANIMATEK_CALENDARIO_RAIZ ) && str_ends_with( $l, '.ics' ) ) ) );
}

/**
 * Los ratos ocupados [inicio, fin], o null si no se puede saber: entonces no se ofrece ningún hueco.
 * Si Google falla, vale la última lectura buena durante un día.
 *
 * @param int $edad Segundos que puede tener la copia antes de volver a pedirla.
 */
function animatek_calendario_ocupado( int $edad = 600 ): ?array {
    $urls = animatek_calendario_direcciones( animatek_agenda()['calendarios'] );
    if ( ! $urls ) {
        return array();
    }
    $guardado = (array) get_option( 'animatek_calendario', array() );
    $nuevo    = array();
    $ocupado  = array();
    foreach ( $urls as $url ) {
        $clave = md5( $url );
        $c     = array_merge( array( 'leido' => 0, 'intento' => 0, 'error' => '', 'ratos' => array() ), $guardado[ $clave ] ?? array() );
        // Tras un fallo se espera un minuto, para no dejar a cada visita esperando a Google.
        if ( time() - $c['leido'] >= $edad && ( ! $c['error'] || time() - $c['intento'] >= 60 ) ) {
            $c['intento'] = time();
            $r            = wp_safe_remote_get( $url, array( 'timeout' => 8 ) );
            $ics          = is_wp_error( $r ) ? '' : (string) wp_remote_retrieve_body( $r );
            $codigo       = is_wp_error( $r ) ? 0 : (int) wp_remote_retrieve_response_code( $r );
            // Un archivo cortado a medias parecería un calendario con menos cosas.
            if ( 200 === $codigo && str_starts_with( $ics, 'BEGIN:VCALENDAR' ) && str_ends_with( rtrim( $ics ), 'END:VCALENDAR' ) ) {
                $c = array(
                    'leido'   => time(),
                    'intento' => time(),
                    'error'   => '',
                    'ratos'   => animatek_ics_ratos( $ics, time() - DAY_IN_SECONDS, time() + ( 7 * ANIMATEK_AGENDA_SEMANAS + 3 ) * DAY_IN_SECONDS, rawurldecode( explode( '/', substr( $url, strlen( ANIMATEK_CALENDARIO_RAIZ ) ) )[0] ) ),
                );
            } else {
                $c['error'] = $codigo && 200 !== $codigo ? "Google responde $codigo" : 'Google no responde bien';
            }
        }
        $nuevo[ $clave ] = $c;
        $ocupado[]       = $c['leido'] > time() - DAY_IN_SECONDS ? $c['ratos'] : null;
    }
    if ( $nuevo !== $guardado ) {
        update_option( 'animatek_calendario', $nuevo, false );
    }
    return in_array( null, $ocupado, true ) ? null : array_merge( ...$ocupado );
}

/* === El formato iCal === */

/** Los ratos ocupados de un archivo .ics entre dos momentos. */
function animatek_ics_ratos( string $ics, int $desde, int $hasta, string $dueno = '' ): array {
    $ics     = preg_replace( '/\r?\n[ \t]/', '', $ics ); // Las líneas largas vienen partidas.
    $zona    = animatek_ics_zona( preg_match( '/^X-WR-TIMEZONE:(.+)$/m', $ics, $m ) ? trim( $m[1] ) : '', animatek_clases_zona() );
    $eventos = array();
    $cambios = array(); // Repeticiones movidas o borradas: el momento original, por evento.
    preg_match_all( '/^BEGIN:VEVENT\r?$(.*?)^END:VEVENT\r?$/ms', $ics, $bloques );
    foreach ( $bloques[1] as $bloque ) {
        $e = animatek_ics_evento( $bloque, $zona, $dueno );
        if ( ! $e ) {
            continue;
        }
        if ( null !== $e['original'] ) {
            $cambios[ $e['uid'] ][ $e['original'] ] = true;
        }
        $eventos[] = $e;
    }
    $ratos = array();
    foreach ( $eventos as $e ) {
        if ( ! $e['ocupa'] ) {
            continue;
        }
        $inicios = $e['regla'] && null === $e['original'] ? animatek_ics_repetir( $e, $desde, $hasta ) : array( $e['inicio'] );
        foreach ( $inicios as $inicio ) {
            $t = $inicio->getTimestamp();
            if ( null === $e['original'] && ( isset( $cambios[ $e['uid'] ][ $t ] ) || isset( $e['menos'][ $t ] ) ) ) {
                continue;
            }
            // En días completos se suman días y no segundos, por los cambios de hora.
            $fin = $e['dias'] ? $inicio->modify( "+{$e['dias']} days" )->getTimestamp() : $t + $e['dura'];
            if ( $fin > $desde && $t < $hasta && $fin > $t ) {
                $ratos[] = array( $t, $fin );
            }
        }
    }
    sort( $ratos );
    return $ratos;
}

function animatek_ics_zona( string $nombre, DateTimeZone $si_no ): DateTimeZone {
    try {
        return '' === $nombre ? $si_no : new DateTimeZone( $nombre );
    } catch ( Exception $e ) {
        return $si_no;
    }
}

/** Una fecha iCal: con Z es UTC, con TZID es de esa zona y solo con el día es medianoche. */
function animatek_ics_fecha( string $valor, string $zona, DateTimeZone $si_no ): ?DateTimeImmutable {
    if ( ! preg_match( '/^(\d{8})(?:T(\d{6})(Z?))?$/', trim( $valor ), $m ) ) {
        return null;
    }
    $tz = empty( $m[3] ) ? animatek_ics_zona( $zona, $si_no ) : new DateTimeZone( 'UTC' );
    return DateTimeImmutable::createFromFormat( '!YmdHis', $m[1] . ( $m[2] ?? '000000' ), $tz ) ?: null;
}

function animatek_ics_evento( string $bloque, DateTimeZone $zona, string $dueno ): ?array {
    $bloque = preg_replace( '/^BEGIN:VALARM.*?^END:VALARM\r?$/ms', '', $bloque );
    $campos = array();
    foreach ( preg_split( '/\R/', trim( $bloque ) ) as $linea ) {
        if ( preg_match( '/^([A-Z-]+)((?:;[^:;=]+=(?:"[^"]*"|[^:;]*))*):(.*)$/', $linea, $m ) ) {
            $campos[ $m[1] ][] = array( $m[3], preg_match( '/;TZID="?([^";:]+)/', $m[2], $z ) ? $z[1] : '', $m[2] );
        }
    }
    $fecha  = static fn( string $c ) => isset( $campos[ $c ] ) ? animatek_ics_fecha( $campos[ $c ][0][0], $campos[ $c ][0][1], $zona ) : null;
    $inicio = $fecha( 'DTSTART' );
    if ( ! $inicio ) {
        return null;
    }
    $entero = 8 === strlen( trim( $campos['DTSTART'][0][0] ) );
    $fin    = $fecha( 'DTEND' );
    if ( ! $fin && isset( $campos['DURATION'] ) ) {
        try {
            $fin = $inicio->add( new DateInterval( ltrim( trim( $campos['DURATION'][0][0] ), '+' ) ) );
        } catch ( Exception $e ) {
            $fin = null;
        }
    }
    $fin = $fin ?? ( $entero ? $inicio->modify( '+1 day' ) : $inicio );

    $menos = array();
    foreach ( $campos['EXDATE'] ?? array() as [ $valores, $tz ] ) {
        foreach ( explode( ',', $valores ) as $v ) {
            $d = animatek_ics_fecha( $v, $tz, $inicio->getTimezone() );
            if ( $d ) {
                $menos[ $d->getTimestamp() ] = true;
            }
        }
    }
    $rechazado = false;
    foreach ( $campos['ATTENDEE'] ?? array() as [ $correo, , $datos ] ) {
        $rechazado = $rechazado || ( $dueno && 0 === strcasecmp( trim( $correo ), "mailto:$dueno" ) && str_contains( $datos, 'PARTSTAT=DECLINED' ) );
    }
    $original = $fecha( 'RECURRENCE-ID' );
    return array(
        'uid'      => trim( $campos['UID'][0][0] ?? '' ),
        'inicio'   => $inicio,
        'dias'     => $entero ? max( 1, (int) $inicio->diff( $fin )->days ) : 0,
        'dura'     => $fin->getTimestamp() - $inicio->getTimestamp(),
        'regla'    => trim( $campos['RRULE'][0][0] ?? '' ),
        'menos'    => $menos,
        'original' => $original ? $original->getTimestamp() : null,
        'ocupa'    => ! $rechazado && 'TRANSPARENT' !== trim( $campos['TRANSP'][0][0] ?? '' ) && 'CANCELLED' !== trim( $campos['STATUS'][0][0] ?? '' ),
    );
}

/**
 * Las repeticiones de un evento dentro de la ventana, mirando día a día si cumple la regla.
 * Con COUNT hay que contar desde el principio; sin él se empieza cerca de la ventana.
 */
function animatek_ics_repetir( array $e, int $desde, int $hasta ): array {
    parse_str( str_replace( ';', '&', $e['regla'] ), $r );
    $inicio = $e['inicio'];
    $tz     = $inicio->getTimezone();
    $hora   = $inicio->format( 'H:i:s' );
    $utc    = new DateTimeZone( 'UTC' );
    $d0     = new DateTimeImmutable( $inicio->format( 'Y-m-d' ), $utc );
    $cada   = max( 1, (int) ( $r['INTERVAL'] ?? 1 ) );
    $veces  = (int) ( $r['COUNT'] ?? 0 );
    $limite = isset( $r['UNTIL'] ) ? animatek_ics_fecha( $r['UNTIL'], '', $tz ) : null;
    $limite = $limite ? $limite->getTimestamp() + ( 8 === strlen( $r['UNTIL'] ) ? DAY_IN_SECONDS - 1 : 0 ) : PHP_INT_MAX;
    $lista  = static fn( string $c ): array => isset( $r[ $c ] ) ? explode( ',', $r[ $c ] ) : array();
    $letras = array( 'MO' => 1, 'TU' => 2, 'WE' => 3, 'TH' => 4, 'FR' => 5, 'SA' => 6, 'SU' => 7 );
    $freq   = $r['FREQ'] ?? '';
    $meses  = array_map( 'intval', $lista( 'BYMONTH' ) );
    $fechas = array_map( 'intval', $lista( 'BYMONTHDAY' ) );
    $dias   = array();
    foreach ( $lista( 'BYDAY' ) as $d ) {
        if ( preg_match( '/^([+-]?\d+)?(MO|TU|WE|TH|FR|SA|SU)$/', $d, $m ) ) {
            $dias[] = array( $letras[ $m[2] ], (int) $m[1] );
        }
    }
    // Lo que la regla no dice se toma de la primera vez.
    if ( 'YEARLY' === $freq && ! $meses && ( $fechas || ! $dias ) ) {
        $meses = $fechas ? range( 1, 12 ) : array( (int) $d0->format( 'n' ) );
    }
    if ( ! $dias && ! $fechas && in_array( $freq, array( 'MONTHLY', 'YEARLY' ), true ) ) {
        $fechas = array( (int) $d0->format( 'j' ) );
    }
    if ( ! $dias && 'WEEKLY' === $freq ) {
        $dias = array( array( (int) $d0->format( 'N' ), 0 ) );
    }
    $lunes   = $letras[ $r['WKST'] ?? 'MO' ] ?? 1;
    $semana  = static fn( DateTimeImmutable $d ): int => intdiv( (int) ( $d->getTimestamp() / DAY_IN_SECONDS ) - ( (int) $d->format( 'N' ) - $lunes + 7 ) % 7, 7 );
    $semana0 = $semana( $d0 );
    $mes     = static fn( DateTimeImmutable $d ): int => 12 * (int) $d->format( 'Y' ) + (int) $d->format( 'n' );
    $toca    = static function ( DateTimeImmutable $d ) use ( $freq, $cada, $d0, $semana, $semana0, $mes, $meses, $fechas, $dias ): bool {
        $salto = match ( $freq ) {
            'DAILY'   => intdiv( $d->getTimestamp() - $d0->getTimestamp(), DAY_IN_SECONDS ),
            'WEEKLY'  => $semana( $d ) - $semana0,
            'MONTHLY' => $mes( $d ) - $mes( $d0 ),
            'YEARLY'  => (int) $d->format( 'Y' ) - (int) $d0->format( 'Y' ),
            default   => 1,
        };
        $n      = (int) $d->format( 'j' );
        $ultimo = (int) $d->format( 't' );
        if ( 0 !== $salto % $cada || ( $meses && ! in_array( (int) $d->format( 'n' ), $meses, true ) )
            || ( $fechas && ! in_array( $n, $fechas, true ) && ! in_array( $n - $ultimo - 1, $fechas, true ) ) ) {
            return false;
        }
        if ( ! $dias ) {
            return true;
        }
        if ( 'YEARLY' === $freq && ! $meses ) { // «El lunes 20 del año».
            $n      = (int) $d->format( 'z' ) + 1;
            $ultimo = 365 + (int) $d->format( 'L' );
        }
        foreach ( $dias as [ $dia, $orden ] ) {
            if ( (int) $d->format( 'N' ) === $dia && ( 0 === $orden || intdiv( $n - 1, 7 ) + 1 === $orden || -intdiv( $ultimo - $n, 7 ) - 1 === $orden ) ) {
                return true;
            }
        }
        return false;
    };

    $d = $d0;
    if ( ! $veces ) {
        $cerca = new DateTimeImmutable( gmdate( 'Y-m-d', $desde - max( $e['dura'], $e['dias'] * DAY_IN_SECONDS ) - 2 * DAY_IN_SECONDS ), $utc );
        $d     = max( $d0, $cerca );
    }
    $salen = array();
    $van   = 0;
    for ( ; $d->getTimestamp() < $hasta + DAY_IN_SECONDS; $d = $d->modify( '+1 day' ) ) {
        if ( ! $toca( $d ) ) {
            continue;
        }
        $cuando = new DateTimeImmutable( $d->format( 'Y-m-d' ) . ' ' . $hora, $tz );
        if ( $cuando->getTimestamp() > $limite || ( $veces && ++$van > $veces ) ) {
            break;
        }
        $salen[] = $cuando;
    }
    return $salen;
}
