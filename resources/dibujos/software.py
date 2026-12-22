"""Las cuatro puertas de /software/: una por instrumento."""
from trazo import *

# --- Nord Modular G1: el patch en NME y el teclado rojo debajo
x,y,w,h=150,44,660,350; b=sombra(x,y,w,h,14)+r(x,y,w,h,P,14)+r(x,y,w,44,INK,14)+r(x,y+28,w,16,INK)
b+=''.join(c(x+26+i*24,y+22,6,L) for i in range(3))+''.join(r(x+w-206+i*48,y+11,40,22,B if i==0 else P2,5) for i in range(4))
for i in range(1,21):
    for j in range(1,10): b+=c(x+i*31.4,y+44+j*31,1.5,'#3b3e46')
def mod(mx,my,mw,mh,col,inner): return r(mx,my,mw,mh,P2,7,'#50545e',2)+r(mx,my,mw,8,col,3)+inner
b+=mod(x+36,y+70,170,104,Y,knob(x+78,y+122,20,.4,Y)+p(f'M{x+122} {y+136}l16 -30v30l16 -30v30l16 -30',Y,5))
b+=mod(x+36,y+194,170,104,'#36b37e',p(f'M{x+58} {y+278}l18 -54l22 26h34l28 28',' #36b37e'.strip(),5))
b+=mod(x+246,y+70,170,228,B,knob(x+331,y+140,34,.62)+r(x+266,y+202,130,68,'#0c0f16',6)+p(f'M{x+276} {y+226}H{x+326}C{x+342} {y+226} {x+342} {y+212} {x+350} {y+212}S{x+362} {y+256} {x+386} {y+260}',B,4))
b+=mod(x+456,y+130,168,104,W,knob(x+500,y+184,20,.7,W)+''.join(r(x+546+i*20,y+216-q,12,q,B if i<2 else G,2) for i,q in enumerate((50,38,24))))
def hilo(x1,y1,x2,y2,q,s=46): return p(f'M{x1} {y1}C{x1+20} {y1+s} {x2-20} {y2+s} {x2} {y2}',q,7)+c(x1,y1,8,q)+c(x2,y2,8,q)
b+=hilo(x+194,y+158,x+262,y+110,Y)+hilo(x+194,y+286,x+262,y+286,'#36b37e',34)+hilo(x+402,y+110,x+472,y+218,B)
x,y,w,h=80,330,800,250; R1='#c62f35'; R2='#a3242a'
b+=sombra(x,y,w,h,20)+r(x,y,w,h,R1,20)+r(x,y+118,w,h-118,R2,20)+r(x,y+118,w,24,R2)
b+=r(x+34,y+26,150,66,'#0c0f16',8)+r(x+48,y+42,82,9,B,3)+r(x+48,y+62,116,9,'#6ea5ff',3)
b+=''.join(r(x+206,y+28+i*22,30,14,INK,4)+c(x+252,y+35+i*22,4,Y if i==1 else '#6d1418') for i in range(3))
for j in range(2):
    for i in range(9):
        a,d=x+300+i*54,y+36+j*46; t=pt(a,d,13,[-60,20,90,-110,40,-20,70,-80,10][(i+j*4)%9]); b+=c(a,d,17,'#0f1012')+c(a,d,14,'#33353b')+p(f'M{a} {d}L{t[0]:.1f} {t[1]:.1f}',W,3.5)
kx,ky,kw=x+92,y+112,34; b+=r(x+28,y+126,18,88,INK,9)+r(x+58,y+126,18,88,INK,9)+r(x+26,y+160,22,16,G,4)+r(x+56,y+142,22,16,G,4)+r(kx-6,ky-4,kw*20+12,126,INK,6)
for i in range(20): b+=r(kx+i*kw,ky,kw-2.5,116,W if i not in(4,6,8) else '#a9c8ff',3)
for i in range(19):
    if i%7 not in(2,6): b+=r(kx+i*kw+kw*.68,ky,kw*.6,70,INK,3)
svg('software/nord-modular.svg',b)

# --- VCV Rack: ECLIPSE, ATEK303 y FILTERTEK
x0,y0=130,70; b=sombra(x0-22,y0-22,744,544,14)+r(x0-22,y0-22,744,544,'#c9cdd6',14)+r(x0-22,y0-22,744,24,'#b4b9c4',10)+r(x0-22,y0+498,744,24,'#b4b9c4',10)
for x,w in ((x0,232),(x0+236,232),(x0+472,228)):
    b+=r(x,y0,w,500,P,4,INK,2)+r(x,y0,w,6,B)+''.join(c(a,d,5,L) for a in(x+16,x+w-16) for d in(y0+18,y0+482))
a=x0+116; b+=r(x0+20,y0+36,192,192,'#0c0f16',8)
for q,n,on,col in ((78,16,(0,3,6,10,13),B),(46,8,(0,3,5),Y)):
    b+=c(a,y0+132,q,'none',L,2)
    pts=[pt(a,y0+132,q,360/n*i) for i in on]
    b+=p('M'+'L'.join(f'{u:.1f} {v:.1f}' for u,v in pts)+'Z',col,3)
    for i in range(n):
        u,v=pt(a,y0+132,q,360/n*i); b+=c(u,v,8 if i in on else 4,col if i in on else G)
u,v=pt(a,y0+132,78,135); b+=p(f'M{a} {y0+132}L{u:.1f} {v:.1f}',W,3)+c(a,y0+132,6,W)
for j in range(2):
    for i in range(3): b+=knob(x0+50+i*66,y0+274+j*66,18,[.4,.7,.3,.8,.5,.2][i+j*3],Y if j else B)
b+=''.join(jack(x0+38+i*52,y0+440,14,(B,Y,G,B)[i]) for i in range(4))
a=x0+236
b+=knob(a+62,y0+86,28,.6)+knob(a+170,y0+86,28,.8)+smiley(a+116,y0+168,34)
b+=knob(a+62,y0+240,24,.35)+knob(a+170,y0+240,24,.65)+knob(a+62,y0+330,24,.75)+knob(a+170,y0+330,24,.45)
b+=''.join(jack(a+38+i*52,y0+440,14,B if i==3 else G)+jack(a+38+i*52,y0+392,14) for i in range(4))
a=x0+472
b+=knob(a+114,y0+92,48,.55)+''.join(r(a+26+i*45,y0+172,38,24,B if i==0 else '#0c0f16',5) for i in range(4))
b+=r(a+26,y0+212,176,92,'#0c0f16',8)+p(f'M{a+38} {y0+254}H{a+100}C{a+124} {y0+254} {a+126} {y0+228} {a+136} {y0+228}S{a+152} {y0+286} {a+190} {y0+290}',B,5)
b+=knob(a+62,y0+344,20,.55)+knob(a+168,y0+344,20,.25)+''.join(jack(a+36+i*52,y0+392,14)+jack(a+36+i*52,y0+440,14,B if i==3 else G) for i in range(4))
b+=cable(x0+38,y0+440,x0+236+38,y0+392,B,96)+cable(x0+90,y0+440,x0+236+142,y0+392,Y,112)+cable(x0+236+194,y0+440,x0+472+36,y0+392,W,76)
svg('software/vcv-rack.svg',b)

# --- M-VAVE FM-1: el sinte entero y, detras, el editor web del ATEK303
x,y,w,h=170,36,620,300; b=sombra(x,y,w,h,14)+r(x,y,w,h,P,14)+r(x,y,w,40,INK,14)+r(x,y+26,w,14,INK)
b+=''.join(c(x+24+i*22,y+20,5.5,L) for i in range(3))+r(x+w/2-90,y+10,180,20,P2,10)
notas=[0,0,5,None,3,0,7,5,None,2,0,8,5,None,3,2]
def patron(X,Y,an,paso,alto,gr):
    o=''
    for i,n in enumerate(notas):
        a=X+i*paso; o+=r(a,Y,an,alto,'#12296a' if i%4 else '#1a3788',2)
        if n is not None: o+=r(a,Y+alto-gr-n*(alto-gr)/8,an,gr,YY if i in(4,11) else B,2)
    return o
YY=Y
b+=smiley(x+48,y+84,24,YY)+r(x+20,y+124,56,10,W,4)+r(x+20,y+142,40,8,G,4)
b+=r(x+98,y+56,w-118,142,'#0a1c4d',8)+patron(x+110,y+68,25,30,118,16)
def pantalla(x,y):
    o=smiley(x+221,y+66,12,YY,'#0a1c4d')+r(x+242,y+56,62,8,W,3)+r(x+242,y+69,38,6,'#6ea5ff',3)+r(x+328,y+56,30,18,'#36b37e',4)
    return o+patron(x+209,y+88,7.5,9.6,62,7)+''.join(c(x+213+i*9.6,y+162,2.4,W if i==6 else '#2f4f9e') for i in range(16))+r(x+209,y+173,36,5,'#6ea5ff',2)+r(x+251,y+173,36,5,'#2f4f9e',2)+r(x+293,y+173,36,5,'#2f4f9e',2)
b+='<g transform="translate(72 222) scale(.98)">'+sombra(0,0,832,400,44).replace('832','800')+fm1(0,0,pantalla,(1,4,8))+'</g>'
svg('software/fm-1.svg',b)

# --- Ableton Live: UZZ, 16 pasos y su matriz
x,y,w,h=70,84,820,472; b=sombra(x,y,w,h,14)+r(x,y,w,h,P,14)+r(x,y,w,44,INK,14)+r(x,y+28,w,16,INK)+c(x+28,y+22,9,Y)+r(x+50,y+16,96,12,W,4)+r(x+w-140,y+13,112,18,B,5)
paso=6
for i in range(16):
    X=x+20+i*49; on=i==paso
    b+=r(X,y+58,45,254,'#2c3a5c' if on else P2,5)+r(X+13,y+68,19,10,Y if on else B if i%4==0 else L,3)
    v=[.5,.7,.35,.9,.55,.2,.8,.45,.6,.95,.3,.7,.5,.85,.25,.65][i]
    b+=knob(X+22.5,y+108,13,v,Y if on else B)
    b+=r(X+10,y+136,25,84,'#0c0f16',4)+r(X+10,y+220-84*v*.9,25,84*v*.9,Y if on else B,4)
    b+=knob(X+22.5,y+246,13,1-v,'#6ea5ff')
    if i in(3,7,12): b+=r(X+10,y+278,25,20,'#0c0f16',4)
    else: b+=r(X+10,y+278,25,20,Y if on else '#36b37e',4)
gx,gy=x+20,y+328
b+=r(gx,gy,250,124,'#0c0f16',8)+p('M'+' '.join(f'{gx+16+i*3:.0f} {gy+62-34*math.sin(i/72*4*math.pi):.1f}' for i in range(73)),'#6ea5ff',5)
b+=r(gx+266,gy,256,124,P2,8)
for j in range(4):
    for i in range(9): b+=r(gx+282+i*25.5,gy+14+j*25.5,18,18,Y if (i,j)==(5,1) else B if (i,j) in((0,0),(2,3),(3,1),(7,2),(8,0),(4,2)) else '#17181b',4)
b+=r(gx+538,gy,242,124,P2,8)+''.join(knob(gx+580+i*79,gy+60,22,[.7,.35,.55][i],B if i!=1 else Y) for i in range(3))
svg('software/ableton-live.svg',b)
