"""Las respuestas de /empezar/ y la tarjeta de las clases."""
from trazo import *
V='#36b37e'; N='#ff8a00'; C='#6ea5ff'
def ventana(x,y,w,h,rot=0):
    b=sombra(x,y,w,h,14)+r(x,y,w,h,P,14)+r(x,y,w,40,INK,14)+r(x,y+26,w,14,INK)+''.join(c(x+24+i*22,y+20,5.5,L) for i in range(3))
    return b
def gira(g,x,y,a): return f'<g transform="rotate({a} {x} {y})">{g}</g>'
def seno(x,y,w,amp,vueltas,col,g=5,fin=1): return p('M'+' '.join(f'{x+w*i/96:.1f} {y-amp*(1-(1-fin)*i/96)*math.sin(i/96*vueltas*2*math.pi):.1f}' for i in range(97)),col,g)
def rack(x0,y0,w,h): return sombra(x0-22,y0-22,w+44,h+44,14)+r(x0-22,y0-22,w+44,h+44,'#c9cdd6',14)+r(x0-22,y0-22,w+44,24,'#b4b9c4',10)+r(x0-22,y0+h-2,w+44,24,'#b4b9c4',10)
def panel(x,y,w,h): return r(x,y,w,h,P,4,INK,2)+r(x,y,w,6,B)+''.join(c(a,d,5,L) for a in(x+16,x+w-16) for d in(y+18,y+h-18))
def clavija(x,y,col,a=0): return f'<g transform="translate({x} {y}) rotate({a})">'+r(-13,-8,26,62,col,9)+r(-13,8,26,7,'#00000030')+r(-6,-44,12,38,'#c9cdd6',3)+r(-6,-34,12,4,INK)+p('M0 -44l-6 -9h12z','#c9cdd6',1,'#c9cdd6')+'</g>'

# --- 1.1 Empiezo de cero: un rack vacio, un modulo y un cable en la mano
x0,y0=130,70; b=rack(x0,y0,700,500)+r(x0,y0+4,700,492,'#8d95a6')
for i in range(20): b+=''.join(c(x0+22+i*34.6,d,4,'#5e6575') for d in(y0+14,y0+486))
b+=panel(x0,y0,232,500)+knob(x0+116,y0+140,62,.12)+smiley(x0+116,y0+290,40)+jack(x0+62,y0+420,18)+jack(x0+170,y0+420,18,B)
b+=p(f'M{x0+170} {y0+420}C{x0+170} {y0+560} {x0+400} {y0+560} {x0+430} {y0+380}','#00000038',14,e='transform="translate(6 10)"')+p(f'M{x0+170} {y0+420}C{x0+170} {y0+560} {x0+400} {y0+560} {x0+430} {y0+380}',Y,13)+c(x0+170,y0+420,14,Y)+c(x0+170,y0+420,6,'#ffffff88')
b+='<g transform="translate(570 396) rotate(16) scale(1.5)">'+clavija(0,0,Y)+'</g>'
b+=''.join(p(f'M{u} {v}L{u2} {v2}',W,7) for u,v,u2,v2 in((622,268,634,244),(654,288,680,276),(590,256,588,230)))
svg('empezar/cero.svg',b)

# --- 1.2 Ya produzco: el DAW en orden y la madeja de cables debajo
x,y,w,h=130,48,700,310; b=ventana(x,y,w,h); cols=[N,B,Y,V]
for t in range(4):
    ty=y+56+t*60; b+=r(x+18,ty,120,50,P2,5)+r(x+18,ty,8,50,cols[t],3)+r(x+40,ty+20,56,9,G,4)
    X=x+148
    for q in ((160,120,240),(250,270),(120,180,220),(530,))[t]:
        b+=r(X,ty,q-6,50,cols[t],5)+''.join(r(X+12+j*15,ty+25-k/2,7,k,'#17181b88',3) for j,k in enumerate([12,26,18,32,10,24,30,14]*5) if X+30+j*15<X+q-6); X+=q
b+=p(f'M{x+392} {y+44}V{y+h-8}',W,4)
b+=r(90,428,780,156,'#c9cdd6',14)+r(90,428,780,18,'#b4b9c4',8)+r(110,446,740,122,P,5)
js=[(150+i*60,480+j*54) for j in range(2) for i in range(12)]
b+=''.join(jack(a,d,14) for a,d in js)
for i,k,col,s in((0,19,Y,60),(14,5,B,-150),(3,22,W,46),(8,13,V,-190),(17,10,N,-120),(1,7,B,-230),(20,11,Y,-170),(4,15,'#e5484d',-90)): b+=cable(*js[i],*js[k],col,s)
svg('empezar/produzco.svg',b)

# --- 1.3 No termino nada: ventanas a medias y una linea de tiempo que se corta
def parche(x,y,w,h,col,n):
    b=ventana(x,y,w,h)+r(x+w-120,y+13,96,14,L,5)
    for i in range(n): b+=r(x+24+i*(w-48)/n,y+62,(w-48)/n-14,h-86,P2,6,'#50545e',2)+knob(x+17+(i+.5)*(w-48)/n,y+112,20,[.3,.7,.5][i],col)+jack(x+17+(i+.5)*(w-48)/n,y+h-52,11,col)
    return b
b=gira(parche(80,50,400,260,V,3),280,180,-6)+gira(parche(480,42,400,260,N,3),680,170,5)+parche(250,116,460,290,B,3)
b+=cable(342,354,480,354,Y,70)
x,y,w,h=90,440,780,140; b+=sombra(x,y,w,h,14)+r(x,y,w,h,P,14)+r(x+20,y+18,w-40,20,INK,5)
b+=''.join(r(x+20+i*46.2,y+24,3,8,G) for i in range(16))
for t in range(2):
    b+=r(x+20,y+50+t*36,176,28,(B,Y)[t],5)+''.join(r(x+30+j*13,y+64+t*36-q/2,6,q,'#17181b88',3) for j,q in enumerate([8,18,12,22,9,16,20,10,14,19,8,15]))
    b+=f'<rect x="{x+206}" y="{y+51+t*36}" width="552" height="26" rx="5" fill="none" stroke="#6b707c" stroke-width="2.5" stroke-dasharray="9 9"/>'
b+=p(f'M{x+200} {y+12}V{y+128}',W,4)+p(f'M{x+190} {y+10}h20l-10 13z',W,2,W)
svg('empezar/atascado.svg',b)

# --- 1.4 Algo concreto: el FM-1, el teclado rojo y un modulo, sobre la mesa
def g1(x,y):
    w,h=560,190; b=sombra(x,y,w,h,18)+r(x,y,w,h,'#c62f35',18)+r(x,y+84,w,h-84,'#a3242a',18)+r(x,y+84,w,20,'#a3242a')
    b+=r(x+24,y+20,108,46,'#0c0f16',6)+r(x+34,y+31,60,7,B,3)+r(x+34,y+46,84,7,C,3)
    for j in range(2):
        for i in range(9): a,d=x+160+i*42,y+27+j*34; t=pt(a,d,10,[-60,20,90,-110,40,-20,70,-80,10][(i+j*4)%9]); b+=c(a,d,13,'#0f1012')+c(a,d,10.5,'#33353b')+p(f'M{a} {d}L{t[0]:.1f} {t[1]:.1f}',W,3)
    kx,ky,kw=x+66,y+82,32; b+=r(x+20,y+94,13,66,INK,6)+r(x+42,y+94,13,66,INK,6)+r(kx-4,ky-3,kw*15+8,96,INK,5)
    for i in range(15): b+=r(kx+i*kw,ky,kw-2.5,88,W,3)
    for i in range(14):
        if i%7 not in(2,6): b+=r(kx+i*kw+kw*.68,ky,kw*.6,54,INK,3)
    return b
b=rack(650,62,190,330)+panel(650,62,190,330)+r(672,96,146,70,'#0c0f16',6)+seno(684,131,122,20,2,B,4)+knob(745,226,32,.62)+''.join(jack(690+i*37,j,12,B if (i,j)==(3,346) else G) for i in range(4) for j in(304,346))
b+=g1(44,54)
b+='<g transform="translate(44 292) scale(.7)">'+sombra(0,0,800,400,44)+fm1(0,0)+'</g>'
b+=c(746,500,74,B)+c(746,500,48,'#dfe8fd')+c(746,500,23,B)
svg('empezar/concreto.svg',b)

# --- 2.x Oir algo hoy: un altavoz y el boton de tocar
b=sombra(130,60,330,520,20)+r(130,60,330,520,P,20)+c(295,200,74,'#0f1012',L,4)+c(295,200,46,'#33353b')+c(295,200,18,'#0f1012')
b+=c(295,418,126,'#0f1012',L,5)+c(295,418,94,'#33353b')+c(295,418,66,P2)+c(295,418,36,B)
b+=''.join(p(f'M{484+i*36} {320-(70+i*46)}A{(70+i*46)*1.5:.0f} {(70+i*46)*1.5:.0f} 0 0 1 {484+i*36} {320+(70+i*46)}',(B,B,C)[i],14) for i in range(3))
b+=c(792,338,92,'#0b2a7a22')+c(782,320,92,Y)+p('M756 276l72 44l-72 44z',INK,12,INK)
svg('empezar/hoy.svg',b)

# --- 2.x Modular y DAW a la vez, unidos por el reloj
x,y,w,h=76,96,440,380; b=ventana(x,y,w,h)
for t in range(5):
    ty=y+56+t*46; b+=r(x+16,ty,70,38,P2,5)+r(x+16,ty,7,38,(N,B,Y,V,B)[t],3)
    for k in range(4):
        if (t*3+k*2)%5: b+=r(x+94+k*83,ty,77,38,(N,B,Y,V,B)[t],5)+p(f'M{x+103+k*83} {ty+12}l11 7l-11 7z',INK,2,INK)
        else: b+=r(x+94+k*83,ty,77,38,'#1b1c20',5)
b+=r(x+16,y+300,408,60,'#0c0f16',8)+''.join(r(x+32+i*24,y+318,16,24,Y if i%4==0 else B if i<9 else L,3) for i in range(16))
b+=rack(640,96,240,400)+panel(640,96,240,400)+knob(702,176,28,.4)+knob(818,176,28,.7)+r(664,232,192,84,'#0c0f16',8)
b+=p('M678 296h20v-46h20v46h28v-46h20v46h28v-46h20v46h26',Y,5)+''.join(jack(686+i*50,j,14,Y if (i,j)==(0,372) else B if (i,j)==(3,430) else G) for i in range(4) for j in(372,430))
b+=c(x+w,y+330,19,'#0f1012',L,4)+cable(x+w,y+330,686,372,Y,120)+cable(836,430,x+w-70,y+h-24,B,130)
svg('empezar/hibrido.svg',b)

# --- 2.x Entender la senal: el osciloscopio y cuatro formas
x,y,w,h=90,46,780,430; b=sombra(x,y,w,h+106,20)+r(x,y,w,h+106,P,20)+r(x+24,y+24,w-48,h-48,'#0c0f16',12)
b+=''.join(p(f'M{x+24+i*61} {y+30}V{y+h-30}','#23262e',2) for i in range(1,12))+''.join(p(f'M{x+30} {y+24+i*95.5}H{x+w-30}','#2e323c',2) for i in range(1,4))
X=x+48; A=w-96; Yb=[y+72+i*95.5 for i in range(4)]
b+=p('M'+f'{X} {Yb[0]+26}'+''.join(f'V{Yb[0]+26-k*13}h{A/8}' for k in(0,2,4,1,3,3,0,2)),B,6)
b+=p(f'M{X} {Yb[1]+26}'+''.join(f'h{A/16}v-52h{A/16}v52' for _ in range(8)),Y,6)
b+=seno(X,Yb[2],A,28,3,V,6)
b+=p('M'+f'{X} {Yb[3]}'+''.join(f'V{Yb[3]-k}h{A/16}' for k in(-20,8,26,-6,14,-24,20,2,-14,24,-2,10,-26,18,-10,6)),W,6)
for i,col in enumerate((B,Y,V,W)): b+=jack(216+i*176,518,24,col)+r(251+i*176,512,62,11,L,5)
svg('empezar/senal.svg',b)

# --- 2.x Techno: caja de ritmos de 16 pasos
x,y,w,h=80,96,800,430; b=sombra(x,y,w,h,24)+r(x,y,w,h,P,24)+r(x+28,y+28,300,150,'#0c0f16',10)
b+=p('M'+' '.join(f'{x+44+i*2.7:.1f} {y+103-58*math.exp(-i/42)*math.sin(26*(1-math.exp(-i/34))):.1f}' for i in range(100)),B,6)
for i in range(6): b+=knob(x+392+i*72,y+66,20,[.7,.4,.55,.85,.3,.6][i],Y if i==0 else B)+knob(x+392+i*72,y+142,20,[.3,.6,.8,.45,.7,.2][i])
for j,(col,on) in enumerate(((Y,(0,4,8,12)),(B,(2,6,10,14)),(V,(4,12)),(C,(0,1,3,5,7,9,10,13,15)))):
    b+=r(x+28,y+204+j*52,54,38,P2,6)+r(x+40,y+220+j*52,30,7,col,3)
    for i in range(16): b+=r(x+94+i*42.4,y+204+j*52,36,38,col if i in on else '#1b1c20' if i//4%2 else '#26282e',6)
b+=f'<rect x="{x+94+8*42.4-5}" y="{y+198}" width="46" height="206" rx="9" fill="none" stroke="{W}" stroke-width="4"/>'
svg('empezar/techno.svg',b)

# --- 2.x Drones: olas lentas, una sobre otra
b=r(0,0,960,640,'#0d1430')+c(694,200,92,Y)
for i,(q,col) in enumerate(((300,'#6ea5ff'),(360,'#4486ff'),(424,'#2c67e0'),(488,'#1d49ad'),(552,'#152f74'))):
    f=1.1+i*.22; am=46-i*5; d='M0 640V'+f'{q}'+' '.join(f'L{k*10} {q-am*math.sin(k/96*f*2*math.pi+i*1.4)-14*math.sin(k/96*3.1*2*math.pi+i):.1f}' for k in range(97))+'V640Z'
    b+=f'<path d="{d}" fill="{col}"/>'
b+=''.join(c(u,v,q,W) for u,v,q in((120,90,3),(260,150,2.4),(380,70,3),(520,120,2.2),(840,80,3),(90,210,2.2),(460,220,2.6)))
svg('empezar/drones.svg',b)

# --- 2.x Que se toque solo: modulos que se alimentan en circulo
b=''; ps=[pt(480,320,220,a) for a in(0,72,144,216,288)]
for i,(u,v) in enumerate(ps):
    u2,v2=ps[(i+1)%5]; mx,my=(u+u2)/2,(v+v2)/2; k=1.36; cx,cy=480+(mx-480)*k,320+(my-320)*k
    b+=p(f'M{u:.0f} {v:.0f}Q{cx:.0f} {cy:.0f} {u2:.0f} {v2:.0f}','#00000030',15,e='transform="translate(5 9)"')+p(f'M{u:.0f} {v:.0f}Q{cx:.0f} {cy:.0f} {u2:.0f} {v2:.0f}',(B,Y,V,W,N)[i],13)
for i,(u,v) in enumerate(ps):
    b+=sombra(u-68,v-68,136,136,14)+r(u-68,v-68,136,136,P,14)+r(u-68,v-68,136,8,(B,Y,V,W,N)[i],4)
    b+=[knob(u,v+6,32,.6),p(f'M{u-42} {v+30}V{v}h28v-24h28v40h28v-26',Y,6),seno(u-44,v+4,88,26,1.5,V,6),''.join(c(u-30+a*30,v-22+d*30,9,W if (a*2+d)%3==0 else L) for a in range(3) for d in range(3)),p(f'M{u-42} {v+30}l22 -52l24 30h38',N,6)][i]
b+=smiley(480,326,62)
svg('empezar/generativo.svg',b)

# --- 2.x Hardware: tres maquinas enchufadas entre si
def caja(x,y,w,h,col,g): return sombra(x,y,w,h,16)+r(x,y,w,h,col,16)+g
x,y=70,60; g=r(x+24,y+24,130,70,'#0c0f16',8)+''.join(r(x+36+i*13,y+80-q,8,q,Y,2) for i,q in enumerate((14,30,22,42,18,34,26,46)))+''.join(knob(x+192+(i%4)*48,y+42+(i//4)*46,13,[.2,.6,.8,.4,.7,.3,.5,.9][i],Y) for i in range(8))+''.join(r(x+24+i*46,y+122+j*44,38,34,B if (i*3+j*5)%7==0 else Y if (i,j)==(4,1) else L,6) for i in range(8) for j in range(2))
b=caja(x,y,400,226,P,g)
x,y=510,60; g=''.join(r(x+22+i*23,y+22+j*23,18,18,B if (i+j*3)%8==0 else V if (i*2+j)%11==0 else Y if (i*5+j*2)%17==0 else '#d3d8e2',4) for i in range(15) for j in range(8))
b+=caja(x,y,386,226,W,g)
x,y,w,h=70,336,826,230; g=r(x+14,y+14,w-28,h-28,INK,8)
for i,(mw,col) in enumerate(((150,W),(130,P2),(170,W),(150,P2),(170,W))):
    X=x+20+sum((150,130,170,150,170)[:i])+i*4; cl=col==W
    g+=r(X,y+20,mw,h-40,'#e3e6ec' if cl else P2,3)+knob(X+mw/2,y+70,24,[.4,.7,.55,.3,.8][i],B if cl else Y)+''.join(jack(X+mw*(k+1)/4,y+136+j*42,11,G if (k+j)%2 else L) for k in range(3) for j in range(2))
b+=caja(x,y,w,h,'#8a6a4a',g)
b+=cable(x+58,y+178,x+20+154+32,y+136,Y,60)+cable(x+20+154+97,y+178,x+20+288+127,y+178,B,56)+cable(x+20+462+75,y+136,x+20+616+42,y+178,'#e5484d',58)
svg('empezar/hardware.svg',b)

# --- Clases: videollamada con un patch compartido
x,y,w,h=90,60,780,500; b=ventana(x,y,w,h)+r(x+18,y+56,520,350,'#0c0f16',8)
X=x+42
for i in range(3):
    b+=r(X+i*160,y+80,152,300,P2,5,'#50545e',2)+r(X+i*160,y+80,152,6,(N,B,V)[i])+knob(X+76+i*160,y+150,30,[.4,.65,.3][i],(Y,B,V)[i])+''.join(jack(X+36+k*40+i*160,j,12) for k in range(3) for j in(y+296,y+344))
b+=r(X+18,y+206,116,56,'#0c0f16',5)+seno(X+28,y+234,96,16,2,B,4)+''.join(r(X+178+k*20,y+256-q,13,q,B,2) for k,q in enumerate((16,30,22,40,14,34)))+p(f'M{X+338} {y+226}h40c16 0 18 -14 24 -14s8 38 40 40',V,5)
b+=cable(X+116,y+344,X+196,y+296,Y,64)+cable(X+276,y+344,X+356,y+296,B,64)
def persona(x,y,fondo,pelo,ropa): return r(x,y,204,167,fondo,8)+f'<path d="M{x+34} {y+167}c0 -46 30 -62 68 -62s68 16 68 62z" fill="{ropa}"/>'+c(x+102,y+66,36,'#f0c7a4')+f'<path d="M{x+64} {y+66}c-4 -32 16 -46 38 -46s42 14 38 46c-8 -16 -20 -20 -38 -20s-30 4 -38 20z" fill="{pelo}"/>'
b+=persona(x+558,y+56,C,'#2b2220',INK)+persona(x+558,y+239,Y,'#7a4a25',B)
b+=p(f'M{x+624} {y+124}v-4a36 36 0 0 1 72 0v4',INK,7)+r(x+616,y+116,14,26,INK,6)+r(x+690,y+116,14,26,INK,6)
b+=r(x+w/2-150,y+426,300,54,INK,27)+c(x+w/2-96,y+453,17,L)+c(x+w/2-40,y+453,17,L)+c(x+w/2+16,y+453,17,L)+r(x+w/2+54,y+436,70,34,'#e5484d',17)
svg('empezar/clases.svg',b)
