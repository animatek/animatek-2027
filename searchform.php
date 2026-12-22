<form method="GET" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="atk-buscar" role="search">
    <label for="search-input" class="sr-only">Buscar en la web</label>
    <input type="search" id="search-input" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="Buscar en la web">
    <button type="submit" class="atk-boton">Buscar</button>
</form>
