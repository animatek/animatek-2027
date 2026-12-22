"""Las carátulas de los cuatro cursos (inc/animatek-cursos.php)."""
from trazo import *

def rack(x,y,w,h): return sombra(x,y,w,h,14)+r(x,y,w,h,'#c9cdd6',14)+r(x,y,w,22,'#b4b9c4',10)+r(x,y+h-22,w,22,'#b4b9c4',10)
CL='#f1f2f5'; CB='#c3c7d0'

# --- VCV Rack desde cero: la primera voz, oscilador, filtro, envolvente y salida en módulos claros
x0,y0=104,92; b=rack(x0-20,y0-22,792,500)
an=(188,188,188,184); X=[x0]
for q in an[:-1]: X.append(X[-1]+q+2)
def onda(i,d,col): return r(X[i]+20,y0+44,148,92,'#0c0f16',8)+p(d,col,6)
for a,q in zip(X,an): b+=r(a,y0,q,456,CL,4,CB,2)+''.join(c(u,v,5,'#a9aeb9') for u in(a+14,a+q-14) for v in(y0+16,y0+440))
def kc(x,y,q,v,col=B): return c(x,y,q*1.3,'#dfe2e8')+knob(x,y,q,v,col)
a=X[0]; b+=onda(0,f'M{a+34} {y0+116}L{a+74} {y0+62}V{y0+116}L{a+114} {y0+62}V{y0+116}L{a+154} {y0+62}V{y0+116}',B)
a=X[1]; b+=onda(1,f'M{a+32} {y0+88}H{a+84}C{a+104} {y0+88} {a+104} {y0+64} {a+114} {y0+64}S{a+130} {y0+116} {a+156} {y0+120}',Y)
a=X[2]; b+=onda(2,f'M{a+32} {y0+120}L{a+58} {y0+60}L{a+84} {y0+88}H{a+122}L{a+156} {y0+120}','#36b37e')
a=X[3]; b+=onda(3,f'M{a+32} {y0+90}'+' '.join(f'L{a+32+i*3} {y0+90-34*math.sin(i/40*6*math.pi)*math.sin(i/40*math.pi):.1f}' for i in range(41)),W)
for i,(v,col) in enumerate(((.55,B),(.7,Y),(.4,'#36b37e'),(.8,B))):
    a=X[i]; b+=kc(a+94,y0+206,36,v,col)
    if i<3: b+=kc(a+52,y0+300,17,.35+i*.15,col)+kc(a+136,y0+300,17,.8-i*.2,col)
    else: b+=''.join(r(a+58+k*40,y0+270+(1-q)*66,28,66*q,(B,B)[k],4) for k,q in enumerate((.85,.7)))
    for k in range(3): b+=jack(a+44+k*50,y0+372,14,'#7b808b')
    for k in range(3): b+=jack(a+44+k*50,y0+418,14,col if k==2 else '#7b808b')
b+=cable(X[0]+144,y0+418,X[1]+44,y0+372,B,74)+cable(X[1]+144,y0+418,X[3]+44,y0+372,Y,86)+cable(X[2]+144,y0+418,X[3]+94,y0+372,'#36b37e',60)
svg('cursos/vcv-rack.svg',b)

# --- Patch Lab 01: un rack de dos filas con cinco patches, un color de cable para cada uno
x0,y0=112,54; b=rack(x0-20,y0-20,776,532)+r(x0-20,y0+236,776,20,'#b4b9c4')
def fila(y,anchos,sem):
    o='';a=x0;js=[]
    for i,q in enumerate(anchos):
        t=(i+sem)%5; o+=r(a,y,q,236,P if (i+sem)%3 else P2,4,INK,2)+r(a,y,q,5,B)
        if t==0: o+=r(a+12,y+18,q-24,56,'#0c0f16',6)+p('M'+' '.join(f'{a+20+k*(q-40)/30:.1f} {y+46-18*math.sin(k/30*4*math.pi):.1f}' for k in range(31)),B,4)+knob(a+q*.3,y+112,13,.6)+knob(a+q*.7,y+112,13,.3)
        elif t==1: o+=''.join(knob(a+q*(.27+.46*(k%2)),y+36+(k//2)*46,12,(.3,.8,.5,.65)[k],Y if k==1 else B) for k in range(4))
        elif t==2: o+=knob(a+q/2,y+50,24,.7,Y)+knob(a+q*.28,y+116,11,.4)+knob(a+q*.72,y+116,11,.8)
        elif t==3: o+=''.join(r(a+14+k*(q-28)/6,y+94-g,(q-28)/6-5,g,Y if k==2 else B,2) for k,g in enumerate((30,56,42,66,22,50)))+''.join(c(a+18+k*(q-28)/6,y+116,4.5,Y if k==2 else L) for k in range(6))
        else: o+=smiley(a+q/2,y+48,24)+knob(a+q*.28,y+112,12,.7)+knob(a+q*.72,y+112,12,.45)
        n=max(2,int(q//42))
        for f in range(2):
            for k in range(n): js.append((a+q*(k+.5)/n,y+162+f*42)); o+=jack(js[-1][0],js[-1][1],11)
        a+=q+2
    return o,js
o1,j1=fila(y0,(142,100,142,110,128,102),0); o2,j2=fila(y0+256,(110,128,142,100,142,102),2); b+=o1+o2
def cb(A,Z,col,s):
    (x1,y1),(x2,y2)=A,Z; d=f'M{x1:.1f} {y1:.1f}C{x1:.1f} {y1+s:.1f} {x2:.1f} {y2+s:.1f} {x2:.1f} {y2:.1f}'
    return p(d,'#00000038',9,e='transform="translate(4 7)"')+p(d,col,8)+p(d,'#ffffff55',2,e='transform="translate(-1 -1.5)"')+''.join(c(u,v,9.5,col)+c(u,v,4,'#ffffff88') for u,v in(A,Z))
n1,n2=len(j1),len(j2)
C=(B,Y,'#36b37e','#ff7a45',W)
for A,Z,col,s in ((j1[3],j1[7],C[0],50),(j1[8],j1[15],C[0],64),(j1[1],j2[1],C[1],40),(j2[3],j2[9],C[1],46),(j1[12],j2[7],C[2],60),(j2[11],j2[15],C[2],40),(j1[n1-1],j2[n2-2],C[3],36),(j2[13],j2[n2-1],C[3],34),(j1[5],j2[4],C[4],56),(j1[13],j1[n1-2],C[4],44)): b+=cb(A,Z,col,s)
svg('cursos/patch-lab.svg',b)

# --- Bitwig desde cero: el arreglo entero, con sus pistas, la automatización y las notas del clip
x,y,w,h=84,54,792,532; O='#ff8a00'; b=sombra(x,y,w,h,14)+r(x,y,w,h,P,14)+r(x,y,w,46,INK,14)+r(x,y+30,w,16,INK)
b+=p(f'M{x+24} {y+13}l18 10l-18 10z',O,2,O)+r(x+58,y+14,18,18,G,3)+c(x+100,y+23,9,'#e5484d')+r(x+300,y+10,190,26,'#0c0f16',6)+''.join(r(x+314+i*21,y+20,13,6,O if i<4 else L,2) for i in range(8))
lx=x+160; lw=w-178
b+=''.join(r(lx+i*lw/8,y+58,2,8 if i%4 else 14,G) for i in range(8))
P4=[(O,((0,2),(2,2),(4,4))),(B,((1,3),(4,2),(6,2))),(Y,((2,2),(4,3))),('#36b37e',((0,4),(5,3)))]
for t,(col,cl) in enumerate(P4):
    ty=y+78+t*56; b+=r(x+16,ty,136,48,P2,5)+r(x+16,ty,8,48,col,3)+r(x+36,ty+12,54,8,W if t==1 else G,4)+r(x+36,ty+29,70,6,L,3)+r(x+36,ty+29,(50,36,58,28)[t],6,col,3)+c(x+132,ty+24,8,INK)+c(x+132,ty+24,4,col)
    b+=r(lx,ty,lw,48,'#1b1c20',4)
    for u,n in cl:
        cx,cw=lx+u*lw/8+2,n*lw/8-4; b+=r(cx,ty,cw,48,col,5)
        k=int(cw//11)
        if t in(0,3): b+=''.join(r(cx+8+i*11,ty+24-q/2,5,q,'#17181b99',2) for i in range(k-1) for q in[8+26*abs(math.sin(i*1.7+t))*(1 if i%4 else 1.15)])
        else: b+=''.join(r(cx+8+i*22,ty+8+((i*5+t*2)%6)*5.5,17,5,'#17181b99',2) for i in range(k//2))
b+=p(f'M{lx+3*lw/8} {y+78+112+42}C{lx+4.4*lw/8} {y+78+112+42} {lx+4.4*lw/8} {y+200} {lx+5.6*lw/8} {y+200}H{lx+lw-6}','#ffffffcc',4)
ry=y+314; b+=r(x+16,ry,w-32,202,'#17181b',8)
for i in range(12): b+=r(x+28,ry+12+i*15,56,13.5,W if i%12 not in(1,3,6,8,10) else '#3a3d44',2)+r(x+92,ry+12+i*15,w-120,13.5,'#22242a' if i%2 else '#1d1f24',2)
gw=(w-120)/16
b+=''.join(r(x+92+i*gw,ry+12,1.5 if i%4 else 2.5,179,'#33363e' if i%4 else '#4a4d55') for i in range(1,16))
for i,n,l in((0,9,2),(2,6,1),(3,4,1),(4,7,2),(6,2,2),(8,9,1),(9,5,2),(11,3,1),(12,6,2),(14,1,2)): b+=r(x+93+i*gw,ry+12+n*15,l*gw-3,13.5,O if i not in(6,14) else Y,3)
px=lx+4.7*lw/8; b+=r(px,y+56,3,248,W)+p(f'M{px-8} {y+54}h19l-9.5 11z',W,1,W)
svg('cursos/bitwig.svg',b)

# --- Curso UZZ: 16 pasos en dos filas y lo que sale de ellos, tono, gate y modulación
x,y,w,h=90,60,780,520; b=sombra(x,y,w,h,14)+r(x,y,w,h,B,14)+r(x,y+8,w,h-8,P,14)+r(x,y+8,w,30,P)+''.join(c(u,v,5,L) for u in(x+16,x+w-16) for v in(y+24,y+h-16))
vs=[.35,.6,.35,.8,.5,.25,.9,.6,.35,.7,.45,1,.55,.3,.75,.5]; paso=6; apag=(3,9,13)
for i in range(16):
    a=x+34+(i%8)*90; d=y+38+(i//8)*150; on=i==paso; col=Y if on else B
    b+=r(a,d,82,140,'#2c3a5c' if on else P2,8,Y if on else None,3 if on else 0)
    b+=knob(a+30,d+36,17,vs[i],col)+''.join(r(a+58,d+14+k*12,12,7,col if k<(1,2,1,1,3,1,4,1,1,2,1,3,1,1,2,1)[i] else '#17181b',2) for k in range(4))
    b+=r(a+10,d+70,62,34,'#0c0f16',4)+r(a+10,d+70+34*(1-vs[i]),62,34*vs[i],col if i not in apag else L,4)
    b+=r(a+10,d+114,62,14,'#17181b' if i in apag else Y if on else '#36b37e',4)
sx,sy=x+34,y+346; b+=r(sx,sy,712,148,'#0c0f16',8)
u=692/16; X=lambda i: sx+10+i*u
b+=''.join(r(X(i),sy+10,1.5,128,'#22252d') for i in range(1,16))+r(X(paso),sy+8,u,132,'#f6b51e33',3)
b+=p('M'+'L'.join(f'{X(i):.1f} {sy+58-vs[i]*42:.1f}L{X(i+1):.1f} {sy+58-vs[i]*42:.1f}' for i in range(16)),B,5)
b+=p('M'+'L'.join(f'{X(i):.1f} {sy+96}L{X(i):.1f} {sy+(96 if i in apag else 74)}L{X(i)+u*.55:.1f} {sy+(96 if i in apag else 74)}L{X(i)+u*.55:.1f} {sy+96}' for i in range(16))+f'L{X(16):.1f} {sy+96}','#36b37e',4)
b+=p('M'+' '.join(f'{X(0)+k*692/120:.1f} {sy+122-12*math.sin(k/120*6*math.pi):.1f}' for k in range(121)),Y,4)
svg('cursos/uzz.svg',b)
