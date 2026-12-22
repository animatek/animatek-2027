"""Trazo común de las ilustraciones: python3 labs.py y python3 software.py las regeneran."""
import math, os
IMG = os.path.join(os.path.dirname(os.path.abspath(__file__)), "../../images/")
INK='#17181b';P='#232428';P2='#2e3036';L='#4a4d55';B='#2c7fff';Y='#f6b51e';W='#f4f5f7';G='#8d919b'
def r(x,y,w,h,f,rx=0,s=None,sw=0): return f'<rect x="{x:.1f}" y="{y:.1f}" width="{w:.1f}" height="{h:.1f}" rx="{rx}" fill="{f}"'+(f' stroke="{s}" stroke-width="{sw}"' if s else '')+'/>'
def c(x,y,q,f,s=None,sw=0): return f'<circle cx="{x:.1f}" cy="{y:.1f}" r="{q}" fill="{f}"'+(f' stroke="{s}" stroke-width="{sw}"' if s else '')+'/>'
def p(d,s,w,f='none',e=''): return f'<path d="{d}" fill="{f}" stroke="{s}" stroke-width="{w}" stroke-linecap="round" stroke-linejoin="round" {e}/>'
def pt(x,y,q,a): a=math.radians(a-90); return x+q*math.cos(a),y+q*math.sin(a)
def knob(x,y,q,v,col=B):
    a0,a1=-135,-135+270*v; A=pt(x,y,q+q*.3,a0);Z=pt(x,y,q+q*.3,a1);E=pt(x,y,q+q*.3,135);u=pt(x,y,q*.25,a1);t=pt(x,y,q*.86,a1);R=q*1.3
    return p(f'M{A[0]:.1f} {A[1]:.1f}A{R:.1f} {R:.1f} 0 1 1 {E[0]:.1f} {E[1]:.1f}',L,q*.14)+p(f'M{A[0]:.1f} {A[1]:.1f}A{R:.1f} {R:.1f} 0 {int(270*v>180)} 1 {Z[0]:.1f} {Z[1]:.1f}',col,q*.16)+c(x,y,q,'#0f1012')+c(x,y,q*.82,'#33353b')+p(f'M{u[0]:.1f} {u[1]:.1f}L{t[0]:.1f} {t[1]:.1f}',W,q*.16)
def jack(x,y,q=13,col=G): return c(x,y,q,'#0f1012',col,4)+c(x,y,q*.36,'#000')
def cable(x1,y1,x2,y2,col,sag):
    d=f'M{x1} {y1}C{x1} {y1+sag} {x2} {y2+sag} {x2} {y2}'
    return p(d,'#00000038',13,e='transform="translate(5 9)"')+p(d,col,11)+p(d,'#ffffff55',2.5,e='transform="translate(-1.5 -2)"')+''.join(c(a,b,12,col)+c(a,b,5,'#ffffff88') for a,b in((x1,y1),(x2,y2)))
def svg(n,b): open(IMG+n,'w').write(f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 960 640">{r(0,0,960,640,"#dfe8fd")}{b}</svg>')
def sombra(x,y,w,h,rx): return r(x+10,y+18,w,h,'#0b2a7a22',rx)

def pantalla_fm(x,y):
    b=""
    b+=r(x+210,y+54,64,10,W,3)+r(x+326,y+54,32,10,B,3)
    ops=[(x+232,y+92),(x+284,y+92),(x+336,y+92),(x+232,y+128),(x+284,y+128),(x+336,y+128)]
    b+=p(f'M{ops[0][0]} {ops[0][1]}V{ops[3][1]}M{ops[1][0]} {ops[1][1]}V{ops[4][1]}M{ops[2][0]} {ops[2][1]}V{ops[5][1]}M{ops[3][0]} {ops[3][1]}H{ops[5][0]}','#6ea5ff',4)
    b+=''.join(r(a-13,d-11,26,22,B if i>2 else Y if i==1 else '#6ea5ff',4) for i,(a,d) in enumerate(ops))
    b+=p('M'+' '.join(f'{x+212+i*3:.0f} {y+166-9*math.sin(i/48*6*math.pi)*(1-i/70):.1f}' for i in range(49)),W,3)
    return b
def fm1(x,y,pantalla=pantalla_fm,teclas=(2,6,9)):
    """El M-VAVE FM-1 entero, de 800 x 400. La pantalla util va de (x+198,y+42) a (x+370,y+186)."""
    w,h=800,400
    b=r(x,y,w,h,'#17181b',44)+r(x+7,y+7,w-14,h-14,P,38)
    def kn(a,d,v): t=pt(a,d,20,v); return c(a,d,27,'#0f1012')+c(a,d,22,'#3a3d44')+p(f'M{a} {d}L{t[0]:.1f} {t[1]:.1f}',W,4)
    for a,d,v in((x+62,y+62,-60),(x+132,y+62,30),(x+62,y+142,80),(x+132,y+142,-20)): b+=kn(a,d,v)
    b+=r(x+186,y+30,196,168,'#0b0c0f',16)+r(x+198,y+42,172,144,'#0a1c4d',6)
    b+=pantalla(x,y)
    for i in range(4): b+=kn(x+444+i*88,y+62,[-70,20,70,-20][i])
    for j in range(2):
        for i in range(6): b+=r(x+414+i*59,y+112+j*46,50,36,'#0f1012',9,L,1.5)+r(x+428+i*59,y+127+j*46,22,6,'#e5484d' if (i,j)==(5,1) else Y if (i,j)==(4,1) else G,3)
    kw=46; kx=x+31
    for i in range(16):
        lit=i in teclas; b+=r(kx+i*kw,y+292,38,80,'#3a3d44' if not lit else '#334a7d',17,'#0f1012',3)+r(kx+i*kw+16,y+308,6,46,B if lit else '#6ea5ff',3)
    for i in range(15):
        if i%7 in(2,6): continue
        b+=r(kx+i*kw+23,y+216,38,66,'#0f1012',17,L,1.5)+r(kx+i*kw+39,y+230,6,36,'#6ea5ff',3)
    return b
def smiley(x,y,q,f=B,t=INK):
    return c(x,y,q,f)+r(x-q*.42,y-q*.45,q*.24,q*.42,t,q*.12)+r(x+q*.18,y-q*.45,q*.24,q*.42,t,q*.12)+p(f'M{x-q*.55:.1f} {y+q*.18:.1f}Q{x} {y+q*.85:.1f} {x+q*.55:.1f} {y+q*.18:.1f}',t,q*.13)
