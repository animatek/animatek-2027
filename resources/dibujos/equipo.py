"""Los aparatos de /gear/, enteros y de frente: python3 equipo.py"""
from trazo import *
import os
os.makedirs(IMG+'equipo',exist_ok=True)
R='#d3202f'; O='#ff5a00'; AZ='#a9c4dd'; T='#36b37e'
def maquina(x,y,w,h,rx=16,f=P): return sombra(x,y,w,h,rx)+r(x,y,w,h,'#17181b',rx)+r(x+5,y+5,w-10,h-10,f,rx-4)

# --- Octatrack y Digitakt
def elektron(x,y,w,pads,leds,cross):
    h=236; b=maquina(x,y,w,h)
    b+=r(x+24,y+24,150,84,'#0c0f16',6)+p('M'+' '.join(f'{x+34+i*2.2:.1f} {y+66-26*math.sin(i*.9)*math.exp(-((i-24)/20)**2):.1f}' for i in range(60)),W,3)
    for i in range(6): b+=knob(x+216+(i%3)*58,y+44+(i//3)*50,15,[.7,.3,.55,.4,.8,.2][i],Y if i==1 else B)
    kx=x+400
    if cross:
        b+=r(kx,y+84,w-430,12,'#0f1012',6)+r(kx+(w-430)*.35,y+64,30,52,W,5)+p(f'M{kx+(w-430)*.35+15} {y+72}v36',INK,3)
        b+=''.join(r(kx+i*44,y+28,34,22,L if i!=2 else Y,5) for i in range(int((w-430)//44)))
    else: b+=''.join(r(kx+(i%4)*36,y+26+(i//4)*44,28,34,L if i!=5 else R,5) for i in range(8))
    n=pads; q=(w-48+8)/n
    for j in range(2 if not cross else 1):
        for i in range(n): b+=r(x+24+i*q,y+(140 if not cross else 146)+j*42,q-8,34 if not cross else 58,P2,6,L,2)+r(x+24+i*q+(q-8)/2-8,y+(148 if not cross else 158)+j*42,16,7,(R if (i+j*n) in leds else L),3)
    return b
b=elektron(70,60,820,16,(0,4,8,10,12),True)+elektron(190,344,580,8,(0,3,6,8,12,14),False)
svg('equipo/elektron.svg',b)

# --- OXI One: la rejilla de 8 x 16
x,y,w,h=50,158,860,324; b=maquina(x,y,w,h,18)
b+=r(x+26,y+24,128,62,'#0c0f16',6)+r(x+38,y+36,52,8,W,3)+r(x+38,y+54,84,8,B,3)+r(x+38,y+70,34,6,L,3)
for i in range(4): b+=knob(x+44+i*56,y+122,14,[.3,.7,.5,.85][i],(B,Y,T,W)[i])
for j in range(3):
    for i in range(4): b+=r(x+26+i*52,y+160+j*38,42,28,L if (i,j)!=(1,1) else B,6)
b+=c(x+48,y+292,11,L)+c(x+90,y+292,11,T)+p(f'M{x+128} {y+284}l14 8l-14 8z',W,3,W)
notas={(0,6),(1,6),(2,4),(3,4),(4,5),(5,3),(6,3),(7,2),(8,6),(9,4),(10,4),(11,1),(12,5),(13,3),(14,2),(15,2)}
for j in range(8):
    for i in range(16):
        f=B if (i,j) in notas else Y if i==5 and (i+j)%3==0 else '#1b1c20'
        b+=r(x+254+i*36.6,y+22+j*35.4,29,28,f,6,W if f!='#1b1c20' else L,2)
svg('equipo/oxi-one.svg',b)

# --- Nord Modular G1, version rack
x,y,w,h=50,170,860,300; b=sombra(x,y,w,h,14)+r(x,y,w,h,'#9f1826',14)+r(x,y,w,h-8,R,14)
b+=r(x+40,y+28,118,196,INK,8)+c(x+88,y+66,25,'#0f1012')+c(x+88,y+66,20,'#33353b')+p(f'M{x+88} {y+62}l-10 -14',W,4)+''.join(r(x+66,y+116+i*32,46,16,L,4) for i in range(3))
b+=f'<path d="M{x+158} {y+28}H{x+800}c14 0 22 8 22 22v96c0 44 -34 78 -78 78H{x+158}z" fill="{AZ}"/>'
for g,(gx,n) in enumerate(((x+186,2),(x+302,2),(x+418,1),(x+482,1))):
    b+=r(gx-24,y+38,n*54+8,176,'none',7,'#f3f7fb',2.5)
    for i in range(n):
        for j in range(3):
            u,v=gx+6+i*54,y+66+j*60; a=pt(u,v,16,[-80,30,110,-30,70,-120,10,140,-60,95,-10,50][(g*3+i*2+j)%12]); b+=c(u,v,20,'#0f1012')+c(u,v,15,'#33353b')+p(f'M{u:.0f} {v:.0f}L{a[0]:.0f} {a[1]:.0f}',W,4)
b+=r(x+532,y+40,150,58,R,7)+r(x+546,y+50,122,38,'#2f8f7a',3)+r(x+556,y+60,66,6,'#c8f3e4',2)+r(x+556,y+72,44,6,'#c8f3e4',2)
for j in range(2):
    for i in range(4): b+=r(x+534+i*38,y+124+j*44,30,17,INK,3)+c(x+549+i*38,y+116+j*44,3,R if (i,j)==(0,0) else '#6d859b')
b+=''.join(r(u,v,22,14,INK,3) for u,v in((x+740,y+36),(x+740,y+66),(x+710,y+51),(x+770,y+51)))
b+=c(x+758,y+146,40,'#0f1012')+c(x+758,y+146,33,'#26282e')+c(x+758,y+126,7,'#0f1012')
b+=''.join(c(x+18 if s<2 else x+w-18,y+(30 if s%2 else h-34),7,'#5d0d15') for s in range(4))
b+=r(x+40,y+248,96,16,W,3)+r(x+40,y+269,60,7,INK,3)+r(x+160,y+262,640,5,'#5d0d15',2)
svg('equipo/nord-g1.svg',b)

# --- Bitwig Connect 4/12
x,y,w,h=165,70,630,496; b=maquina(x,y,w,h,20,'#222327')
b+=f'<path d="M{x+5} {y+21}a16 16 0 0 1 16 -16H{x+w-21}a16 16 0 0 1 16 16V{y+120}H{x+5}z" fill="{O}"/>'
b+=''.join(c(x+36+i*13,y+38+j*13,4.6,W) for j,f in enumerate(('0110110','1111111','1101011')) for i,k in enumerate(f) if k=='1')
b+=r(x+w-162,y+32,64,11,W,3)+r(x+w-162,y+51,98,14,W,3)
b+=''.join(jack(x+58+i*103,y+120,15,W) for i in range(6))
for k in range(9): b+=''.join(c(x+128+m*18,y+190+k*18,5.5,O if k<4 and k>1 else T if k>=4 else L) for m in(0,1))
b+=''.join(r(x+50,y+186+k*27,46,8,L if k!=2 else W,3) for k in range(6))
for a in range(-140,141,14): u=pt(x+350,y+270,92,a); b+=c(u[0],u[1],4.6,O if a<60 else L)
b+=c(x+350,y+270,74,'#0f1012')+c(x+350,y+270,62,'#2c2e34')+p('M%.0f %.0fL%.0f %.0f'%(*pt(x+350,y+270,34,60),*pt(x+350,y+270,56,60)),W,6)
b+=''.join(c(x+530,y+196+k*72,24,'#0f1012',L,2)+r(x+518,y+193+k*72,24,6,G,3) for k in range(3))
for i in range(3): b+=r(x+40+i*72,y+418,60,40,'#0f1012',7,L,2)
b+=c(x+70,y+438,8,R)+r(x+134,y+430,16,16,W,2)+p(f'M{x+208} {y+430}l14 8l-14 8z',T,3,T)
b+=''.join(r(x+286+i*62,y+418,52,40,'#0f1012',7,L,2)+r(x+300+i*62,y+435,24,6,G if i!=2 else O,3) for i in range(5))
svg('equipo/bitwig-connect.svg',b)
