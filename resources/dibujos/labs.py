from trazo import *

# --- VCV Rack: tres modulos y sus cables
x0,y0=130,70; b=sombra(x0-22,y0-22,744,544,14)+r(x0-22,y0-22,744,544,'#c9cdd6',14)+r(x0-22,y0-22,744,24,'#b4b9c4',10)+r(x0-22,y0+498,744,24,'#b4b9c4',10)
mods=[(x0,232),(x0+236,232),(x0+472,228)]
for x,w in mods:
    b+=r(x,y0,w,500,P,4,INK,2)+r(x,y0,w,6,B)
    for sx in(x+16,x+w-16): b+=c(sx,y0+18,5,L)+c(sx,y0+482,5,L)
a=x0
b+=r(a+30,y0+42,172,96,'#0c0f16',8)+p('M'+' '.join(f'{a+44+i*2:.0f} {y0+90-30*math.sin(i/72*4*math.pi):.1f}' for i in range(73)),B,5)
b+=knob(a+116,y0+216,44,.62)+knob(a+62,y0+320,22,.35)+knob(a+170,y0+320,22,.75)
for i in range(4): b+=jack(a+38+i*52,y0+440,14,B if i==3 else G)
for i in range(4): b+=jack(a+38+i*52,y0+390,14)
a=x0+236
for i in range(8):
    x=a+34+(i%4)*55; y=y0+80+(i//4)*92; b+=knob(x,y,18,[.3,.8,.5,.95,.15,.6,.4,.7][i],Y if i==2 else B)+c(x,y+40,6,Y if i==2 else L)
b+=r(a+26,y0+258,180,54,'#0c0f16',8)
for i,h in enumerate([18,34,24,40,12,30,20,36]): b+=r(a+36+i*21,y0+304-h,13,h,Y if i==2 else B,2)
b+=''.join(jack(a+38+i*52,y0+390,14)+jack(a+38+i*52,y0+440,14,B if i==0 else G) for i in range(4))
a=x0+472
b+=knob(a+114,y0+92,48,.45)+r(a+26,y0+180,176,84,'#0c0f16',8)+p(f'M{a+38} {y0+214}H{a+108}C{a+128} {y0+214} {a+128} {y0+196} {a+138} {y0+196}S{a+152} {y0+250} {a+190} {y0+252}',B,5)
b+=knob(a+62,y0+320,22,.55)+knob(a+168,y0+320,22,.25)
b+=''.join(jack(a+36+i*52,y0+390,14)+jack(a+36+i*52,y0+440,14,B if i==3 else G) for i in range(4))
b+=cable(x0+194,y0+440,x0+472+36,y0+390,B,120)+cable(x0+236+38,y0+440,x0+90,y0+390,Y,88)+cable(x0+236+142,y0+390,x0+472+140,y0+440,W,72)
svg('labs/vcv-rack.svg',b)

# --- Bitwig: lanzador de clips arriba y The Grid abajo
x,y,w,h=90,62,780,516; b=sombra(x,y,w,h,14)+r(x,y,w,h,P,14)+r(x,y,w,46,INK,14)+r(x,y+30,w,16,INK)
b+=p(f'M{x+24} {y+13}l18 10l-18 10z',B,2,B)+r(x+58,y+14,18,18,G,3)+c(x+100,y+23,9,'#e5484d')
b+=r(x+300,y+10,180,26,'#0c0f16',6)+''.join(r(x+314+i*21,y+20,13,6,B if i<5 else L,2) for i in range(8))
cols=['#ff8a00','#2c7fff','#f6b51e','#36b37e']; on={(0,0),(0,1),(0,3),(1,0),(1,2),(1,4),(2,1),(2,2),(2,3),(3,0),(3,2),(3,4)}
for t in range(4):
    ty=y+62+t*46; b+=r(x+18,ty,138,38,P2,5)+r(x+18,ty,8,38,cols[t],3)+r(x+38,ty+15,56,8,G,4)+c(x+134,ty+19,9,INK)+c(x+134,ty+19,4,cols[t])
    for k in range(5):
        cx=x+166+k*120
        if (t,k) in on:
            b+=r(cx,ty,112,38,cols[t],5)+p(f'M{cx+10} {ty+12}l11 7l-11 7z','#17181b',2,'#17181b')
            b+=''.join(r(cx+32+j*12,ty+19-q/2,6,q,'#17181b88',3) for j,q in enumerate([10,20,14,24,8,18]) )
        else: b+=r(cx,ty,112,38,'#1b1c20',5)
gy=y+262; b+=r(x+18,gy,w-36,h-280,'#17181b',8)
for i in range(1,24):
    for j in range(1,8): b+=c(x+18+i*31,gy+j*29.5,1.6,'#3b3e46')
def mod(mx,my,mw,mh,col,inner): return r(mx,my,mw,mh,P2,8,'#50545e',2)+r(mx,my,mw,9,col,4)+inner
b+=mod(x+50,gy+44,140,140,cols[0],p(f'M{x+72} {gy+122}l24 -44v44l24 -44v44l24 -44v44',cols[0],6))
b+=mod(x+290,gy+44,140,140,cols[1],knob(x+360,gy+118,34,.6))
b+=mod(x+530,gy+44,180,140,cols[3],p(f'M{x+552} {gy+160}l26 -78l30 38h42l36 40',cols[3],6))
for x1,x2,q in((x+190,x+290,cols[0]),(x+430,x+530,cols[1])): b+=p(f'M{x1} {gy+114}C{x1+50} {gy+114} {x2-50} {gy+114} {x2} {gy+114}',q,8)+c(x1,gy+114,9,q)+c(x2,gy+114,9,q)
svg('labs/bitwig.svg',b)

# --- M-VAVE FM-1
svg('labs/fm-1.svg',sombra(80,120,800,400,44)+fm1(80,120))
