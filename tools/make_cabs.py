"""Draws the side-view vehicle pictures in public/assets/img/cabs. Run: python3 tools/make_cabs.py"""
import os
OUT = os.path.join(os.path.dirname(__file__), '..', 'public', 'assets', 'img', 'cabs')
GLASS = '#24404f'
def wheel(x, r):
    spokes = ''.join(f'<path d="M{x} 300V{300-r*.6}" stroke="#8b979c" stroke-width="7" transform="rotate({a} {x} 300)"/>' for a in range(0, 360, 60))
    return f'<circle cx="{x}" cy="300" r="{r+9}" fill="#1b2124"/><circle cx="{x}" cy="300" r="{r}" fill="#23292c"/><circle cx="{x}" cy="300" r="{r*.68}" fill="#dfe5e7"/>{spokes}<circle cx="{x}" cy="300" r="7" fill="#5f6b70"/>'
def car(name, body, shade, glass, wheels, r, doors, handles, front, rear, sill, extra=''):
    w = ''.join(wheel(x, r) for x in wheels)
    arches = ''.join(f'<circle cx="{x}" cy="300" r="{r+16}" fill="#2b3236"/>' for x in wheels)
    svg = f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 380" width="800" height="380"><defs><linearGradient id="b" x2="0" y2="1"><stop stop-color="#fff"/><stop offset="1" stop-color="#dfe7e9"/></linearGradient><clipPath id="c"><path d="{body}"/></clipPath><clipPath id="g"><path d="{glass}"/></clipPath></defs>
<ellipse cx="400" cy="338" rx="350" ry="15" fill="#10251a" opacity=".22"/>
<path d="{body}" fill="url(#b)"/><g clip-path="url(#c)"><path d="{shade}" fill="#c3ced2"/>{arches}</g>
<path d="{glass}" fill="{GLASS}"/><g clip-path="url(#g)"><path d="M300 0L230 400H290L360 0ZM520 0L450 400H480L550 0Z" fill="#fff" opacity=".12"/>{extra}</g>
<path d="{doors}" fill="none" stroke="#a9b6ba" stroke-width="3"/><path d="{handles}" stroke="#8d9a9f" stroke-width="7" stroke-linecap="round"/>
<path d="{front}" fill="#FFE9A8" stroke="#a9b6ba" stroke-width="2"/><path d="{rear}" fill="#E0443A"/><path d="{sill}" stroke="#2DB31A" stroke-width="9" stroke-linecap="round" fill="none"/>{w}</svg>'''
    open(os.path.join(OUT, name + '.svg'), 'w').write(svg)
P = lambda xs, y0, y1: ''.join(f'<path d="M{x} {y0}V{y1}" stroke="#eef3f4" stroke-width="12"/>' for x in xs)
car('sedan', 'M52 268Q44 214 84 202L188 190Q256 122 330 116L450 116Q520 118 592 188L700 204Q750 214 752 262Q754 304 724 304L84 304Q56 304 52 268Z', 'M0 262H800V320H0Z',
    'M222 190Q276 142 336 138L444 138Q500 142 552 190Z', (188, 612), 42, 'M388 128V292M262 194Q250 250 268 292M556 194Q548 250 536 290', 'M352 214H376M512 214H536', 'M700 212L746 226Q744 240 716 238Z', 'M56 216H86V236H52Z', 'M256 270H540', P([392], 100, 200))
car('mpv', 'M46 262Q42 190 66 150Q78 118 130 112L430 106Q506 108 584 182L700 206Q752 216 754 264Q756 306 726 306L80 306Q50 306 46 262Z', 'M0 264H800V320H0Z',
    'M92 184Q96 136 136 132L428 128Q490 130 546 184Z', (182, 616), 45, 'M404 120V294M246 120V200Q236 250 262 292M552 190Q546 250 540 290', 'M366 212H392M508 212H532', 'M698 212L748 228Q746 244 712 240Z', 'M52 176H70V228H47Z', 'M256 272H540', P([408, 246], 100, 200))
car('suv', 'M50 250Q46 186 74 140Q84 104 134 100L424 96Q492 98 560 172L694 192Q750 202 752 250Q754 292 724 292L84 292Q52 292 50 250Z', 'M0 246H800V320H0Z',
    'M98 172Q104 124 142 120L420 116Q474 118 524 172Z', (186, 610), 52, 'M392 108V282M244 108V190Q238 240 262 280M534 178Q528 240 524 280', 'M354 200H380M492 200H516', 'M690 200L746 214Q744 232 706 228Z', 'M56 166H76V216H51Z', 'M268 258H530', P([396, 244], 90, 190) )
car('traveller', 'M40 270V110Q42 62 92 58L560 58Q610 60 650 150L716 188Q752 206 752 262Q752 306 722 306L76 306Q42 306 40 270Z', 'M0 258H800V320H0Z',
    'M72 172V112Q74 90 98 88L552 88Q580 90 616 160Q618 172 604 172Z', (178, 620), 43, 'M446 76V294M540 76V200Q536 250 540 290M72 206H640', 'M464 222H488M560 222H582', 'M694 200L748 222Q748 242 712 238Z', 'M41 200H58V246H41Z', 'M250 274H540', P([164, 256, 348, 446, 540], 70, 200))
car('coach', 'M30 274V88Q32 44 76 42L700 42Q748 44 756 110L766 230Q768 306 734 306L64 306Q32 306 30 274Z', 'M0 250H800V320H0Z',
    'M52 172V86Q54 66 76 66L694 66Q728 70 736 172Z', (180, 610), 43, 'M676 60V296M30 198H764', 'M690 222H710', 'M734 244H766V270H740Z', 'M30 214H44V262H30Z', 'M250 274H540', P([150, 254, 358, 462, 566, 676], 50, 200))
