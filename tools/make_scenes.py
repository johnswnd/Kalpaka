"""Draws the destination posters in public/assets/img/scenes. Run: python3 tools/make_scenes.py"""
import math, random, os
OUT = os.path.join(os.path.dirname(__file__), '..', 'public', 'assets', 'img', 'scenes')
W, H = 1200, 1000
f = lambda v: f'{v:.1f}'.rstrip('0').rstrip('.')

class Scene:
    def __init__(s, name, sky):
        s.name, s.defs, s.body, s.n = name, [], [], 0
        random.seed(name)
        s.rect(0, 0, W, H, s.grad(*sky))
    def id(s):
        s.n += 1
        return f'{s.name[:3]}{s.n}'
    def grad(s, a, b, x2=0, y2=1):
        i = s.id()
        s.defs.append(f'<linearGradient id="{i}" x1="0" y1="0" x2="{x2}" y2="{y2}"><stop stop-color="{a}"/><stop offset="1" stop-color="{b}"/></linearGradient>')
        return f'url(#{i})'
    def add(s, x): s.body.append(x)
    def rect(s, x, y, w, h, c, r=0, o=1): s.add(f'<rect x="{f(x)}" y="{f(y)}" width="{f(w)}" height="{f(h)}" rx="{r}" fill="{c}"' + (f' opacity="{o}"' if o < 1 else '') + '/>')
    def circle(s, x, y, r, c, o=1): s.add(f'<circle cx="{f(x)}" cy="{f(y)}" r="{f(r)}" fill="{c}"' + (f' opacity="{o}"' if o < 1 else '') + '/>')
    def path(s, d, c, extra=''): s.add(f'<path d="{d}" fill="{c}" {extra}/>')
    def line(s, d, c, w, o=1): s.add(f'<path d="{d}" fill="none" stroke="{c}" stroke-width="{f(w)}" stroke-linecap="round" stroke-linejoin="round"' + (f' opacity="{o}"' if o < 1 else '') + '/>')
    def pill(s, x, y, w, h, c, o=1): s.rect(x, y, w, h, c, h / 2, o)
    def sun(s, x, y, r, c='#FFE38A'):
        s.circle(x, y, r * 1.7, c, .22); s.circle(x, y, r * 1.32, c, .3); s.circle(x, y, r, c)
    def clouds(s, y, c='#fff', o=.75, n=4):
        for _ in range(n):
            x, w, yy = random.uniform(80, 1000), random.uniform(120, 260), y + random.uniform(-70, 70)
            s.pill(x, yy, w, 26, c, o); s.pill(x + w * .25, yy - 20, w * .55, 26, c, o)
    def ridge(s, y, amp, c, seed, rough=1.0, bottom=H):
        r = random.Random(seed); ph = [r.uniform(0, 6.3) for _ in range(4)]
        ys = lambda x: y - amp * (math.sin(x / 260 * rough + ph[0]) * .55 + math.sin(x / 120 * rough + ph[1]) * .28 + math.sin(x / 57 * rough + ph[2]) * .12)
        pts = [(x, ys(x)) for x in range(0, W + 1, 30)]
        s.path('M0 %d' % bottom + ''.join(f'L{x} {f(v)}' for x, v in pts) + f'L{W} {bottom}Z', c)
        return ys
    def peaks(s, pts, c, shade=None):
        d = f'M{pts[0][0]} {H}' + ''.join(f'L{x} {y}' for x, y in pts) + f'L{pts[-1][0]} {H}Z'
        s.path(d, c, f'stroke="{c}" stroke-width="36" stroke-linejoin="round"')
    def mist(s, y, n=5, c='#fff', o=.5):
        for _ in range(n):
            w = random.uniform(220, 520); s.pill(random.uniform(-60, 1000), y + random.uniform(-26, 26), w, random.uniform(16, 30), c, o)
    def ripples(s, y0, y1, c='#fff', o=.4, n=26, cx=None):
        for i in range(n):
            t = random.random(); y = y0 + (y1 - y0) * t; w = 40 + 170 * t * random.random()
            x = random.gauss(cx, 60 + 130 * t) - w / 2 if cx else random.uniform(0, W)
            s.pill(x, y, w, 5 + 7 * t, c, o)
    def palm(s, x, y, h, lean, trunk, leaf, leaf2, size=1.0):
        tx, ty = x + lean, y - h; w = 13 * size
        s.path(f'M{f(x-w)} {f(y)}Q{f(x+lean*.15-w*.6)} {f(y-h*.55)} {f(tx-w*.35)} {f(ty)}L{f(tx+w*.35)} {f(ty)}Q{f(x+lean*.15+w*.7)} {f(y-h*.5)} {f(x+w)} {f(y)}Z', trunk)
        L = 150 * size
        for i, a in enumerate([-172, -146, -118, -90, -62, -34, -8, 14, 194]):
            a = math.radians(a + random.uniform(-7, 7)); l = L * random.uniform(.85, 1.08)
            ex, ey = tx + math.cos(a) * l, ty + math.sin(a) * l * .55 + l * .38
            mx, my = tx + math.cos(a) * l * .55, ty + math.sin(a) * l * .8 - l * .12
            t = 26 * size
            s.path(f'M{f(tx)} {f(ty)}Q{f(mx)} {f(my-t*.5)} {f(ex)} {f(ey)}Q{f(mx)} {f(my+t*1.25)} {f(tx)} {f(ty)}Z', leaf if i % 2 else leaf2)
        for dx in (-9, 6): s.circle(tx + dx * size, ty + 12 * size, 9 * size, trunk)
    def pine(s, x, y, h, c, c2):
        s.rect(x - h * .025, y - h * .2, h * .05, h * .22, '#4b3a28')
        for i in range(4):
            yy = y - h * .14 - i * h * .2; w = h * (.24 - i * .045)
            s.path(f'M{f(x)} {f(yy-h*.3)}L{f(x-w)} {f(yy)}Q{f(x)} {f(yy+h*.05)} {f(x+w)} {f(yy)}Z', c)
            s.path(f'M{f(x)} {f(yy-h*.3)}L{f(x+w*.1)} {f(yy+h*.02)}L{f(x+w)} {f(yy)}Z', c2)
    def birds(s, x, y, c='#24433b', n=5):
        for i in range(n):
            bx, by, k = x + random.uniform(-130, 130), y + random.uniform(-60, 60), random.uniform(12, 20)
            s.line(f'M{f(bx-k)} {f(by-k*.4)}Q{f(bx-k*.4)} {f(by-k*.6)} {f(bx)} {f(by)}Q{f(bx+k*.4)} {f(by-k*.6)} {f(bx+k)} {f(by-k*.4)}', c, 4)
    def houseboat(s, x, y, k=1.0):
        g = lambda a, b: (f(x + a * k), f(y + b * k)); P = lambda *p: 'M' + 'L'.join(f'{a} {b}' for a, b in [g(*q) for q in p]) + 'Z'
        Q = lambda t: ''.join(c if isinstance(c, str) else ' %s %s ' % g(*c) for c in t)
        s.path(P((-150, -78), (150, -78), (150, 0), (-150, 0)), '#5a3517')
        for i in range(6): s.rect(x + (-138 + i * 48) * k, y - 64 * k, 32 * k, 40 * k, '#FFD98A' if i % 3 else '#8a5a2b', 4)
        s.path(Q(['M', (-196, -62), 'Q', (-186, -150), (-96, -152), 'L', (110, -152), 'Q', (186, -148), (190, -62), 'Z']), '#C98F45')
        s.path(Q(['M', (-196, -62), 'Q', (-186, -150), (-96, -152), 'L', (-40, -152), 'Q', (-120, -140), (-128, -62), 'Z']), '#E3B367')
        for i in range(7): s.line(Q(['M', (-150 + i * 46, -140 + abs(i - 3) * 3), 'L', (-160 + i * 50, -66)]), '#A66F2D', 3 * k)
        s.path(Q(['M', (-60, -152), 'Q', (-50, -182), (0, -182), 'L', (40, -182), 'Q', (84, -180), (90, -152), 'Z']), '#B67C36')
        s.path(Q(['M', (-292, -58), 'Q', (-240, -10), (-170, -8), 'L', (190, -8), 'Q', (244, -10), (276, -44), 'Q', (262, 34), (190, 40), 'L', (-190, 40), 'Q', (-270, 26), (-292, -58), 'Z']), '#2c1c12')
        s.line(Q(['M', (-262, -20), 'Q', (-220, 6), (-170, 6), 'L', (200, 6)]), '#C98F45', 5 * k)
    def elephant(s, x, y, k, c, c2):
        g = lambda t: ''.join(q if isinstance(q, str) else f' {f(x+q[0]*k)} {f(y+q[1]*k)} ' for q in t)
        for lx in (-92, 34): s.rect(x + lx * k, y - 96 * k, 40 * k, 96 * k, c2, 12)
        s.path(g(['M', (-130, -110), 'Q', (-136, -210), (-20, -214), 'Q', (60, -216), (84, -176), 'L', (90, -90), 'Q', (0, -58), (-126, -76), 'Z']), c)
        for lx in (-126, 4): s.rect(x + lx * k, y - 110 * k, 44 * k, 110 * k, c, 12)
        s.path(g(['M', (60, -206), 'Q', (120, -246), (160, -200), 'Q', (180, -170), (174, -120), 'Q', (170, -60), (196, -28), 'Q', (200, -14), (184, -16), 'Q', (146, -40), (144, -110), 'Q', (100, -100), (66, -140), 'Z']), c)
        s.path(g(['M', (74, -200), 'Q', (30, -200), (34, -140), 'Q', (50, -96), (92, -126), 'Q', (110, -160), (74, -200), 'Z']), c2)
        s.line(g(['M', (148, -122), 'Q', (170, -92), (200, -96)]), '#FFF6DF', 9 * k)
        s.circle(x + 132 * k, y - 172 * k, 5 * k, '#fff')
        s.line(g(['M', (-130, -150), 'Q', (-160, -120), (-150, -74)]), c, 8 * k)
    def save(s):
        svg = f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {W} {H}" width="{W}" height="{H}"><defs>{"".join(s.defs)}</defs>{"".join(s.body)}</svg>'
        open(os.path.join(OUT, s.name + '.svg'), 'w').write(svg)

def tea_hill(s, y, amp, c1, c2, row, seed, n=11, gap=30):
    ys = s.ridge(y, amp, s.grad(c1, c2), seed, .8)
    for i in range(1, n):
        g = gap * i * (1 + i * .045)
        s.line('M' + 'L'.join(f'{x} {f(ys(x) + g + 10 * math.sin(x / 90 + i))}' for x in range(-20, W + 21, 40)), row, 7 + i * 1.1, .55)

s = Scene('munnar', ('#FDD79A', '#FFF3D6')); s.sun(760, 270, 70, '#FFF6CF'); s.clouds(170, n=3)
s.ridge(430, 150, '#9CC7C4', 3, .8); s.mist(430); s.ridge(520, 110, '#6BAA94', 8); s.mist(520, 6)
s.ridge(610, 70, '#3F9160', 5)
tea_hill(s, 680, 70, '#5DBB2F', '#2B8A24', '#1F6E1E', 12); tea_hill(s, 830, 60, '#8AD21E', '#3FA31B', '#2C8517', 21, 7, 32)
for x in (420, 700, 905): s.palm(x, 700 + (x % 7) * 6, 120, 8, '#4c3a24', '#1d5d2a', '#2c7a33', .42)
s.save()

s = Scene('wayanad', ('#8FD0EE', '#E9F7F3')); s.clouds(170); s.birds(780, 250)
s.peaks([(-60, 640), (190, 380), (330, 470), (600, 210), (800, 430), (960, 330), (1260, 620)], '#5FA59B')
s.path('M600 210L500 330Q560 350 590 320Q640 370 690 316Z', '#7DBCAE'); s.mist(520, 7, o=.6)
s.ridge(600, 80, '#3C8B66', 4); s.path('M588 520Q560 640 575 760L650 760Q640 620 622 520Z', '#EAF8FF')
for i in range(5): s.line(f'M{592+i*8} 540Q{580+i*9} 640 {588+i*12} 755', '#A9DCF2', 4)
s.ridge(740, 60, '#256F43', 9)
s.path('M0 1000L0 800Q330 740 560 760L690 760Q900 750 1200 830L1200 1000Z', s.grad('#36A6D8', '#14679A')); s.ripples(785, 985, n=22, cx=610)
for x, h in ((90, 330), (215, 260), (985, 280), (1110, 360)): s.pine(x, 880, h, '#13502f', '#1c6a3d')
s.save()

s = Scene('vagamon', ('#BFE6F7', '#FFFBE4')); s.sun(420, 230, 56, '#FFF0A8'); s.clouds(200, n=4)
s.ridge(470, 90, '#A5D3B4', 2); s.ridge(560, 80, '#79C063', 6, .7); s.mist(545, 4, o=.55)
s.ridge(660, 90, s.grad('#A2DB3A', '#5DB52A'), 14, .6)
for i in range(9): s.pine(470 + i * 56, 640 + abs(i - 4) * 9, 150 + (i * 37) % 60, '#1f6b3c', '#2d8a4c')
s.ridge(800, 60, s.grad('#6FC626', '#2F9324'), 25, .55)
s.path('M560 1000Q640 900 600 860Q560 815 660 775L684 778Q600 825 660 862Q730 910 700 1000Z', '#F6E3B0')
for x, h in ((170, 420), (300, 330), (1010, 390)): s.pine(x, 930, h, '#11472a', '#1a6038')
s.save()

s = Scene('alleppey', ('#FFC46B', '#FFF0C9')); s.sun(640, 380, 82, '#FFF3C4'); s.birds(820, 220)
s.ridge(500, 24, '#7FAF6A', 3, 1.4, 560)
for i in range(13): s.palm(40 + i * 95, 530, 90 + (i * 53) % 70, (-1) ** i * 14, '#50643a', '#3f7d46', '#57964f', .5)
s.rect(0, 520, W, 480, s.grad('#F2B45E', '#0E6D7A')); s.ripples(530, 980, '#FFF3C4', .55, 44, 640)
s.houseboat(600, 740, 1.12); s.path('M320 800Q600 850 900 800Q860 880 600 884Q360 880 320 800Z', '#0b4c55', 'opacity=".35"')
s.path('M0 1000L0 840Q120 850 200 1000Z', '#123f27'); s.path('M1200 1000L1200 800Q1060 850 1000 1000Z', '#123f27')
s.palm(90, 960, 620, 150, '#3b2a1a', '#14522f', '#1f7040', 1.7); s.palm(1130, 960, 700, -110, '#3b2a1a', '#14522f', '#1f7040', 1.8)
s.save()

s = Scene('kumarakom', ('#7CCBE8', '#EAF9EF')); s.clouds(190, n=5); s.birds(520, 330, n=8)
s.ridge(500, 20, '#6BB07C', 7, 1.6, 560)
for i in range(11): s.palm(60 + i * 110, 520, 70 + (i * 41) % 60, (-1) ** i * 10, '#51704a', '#3b8a53', '#4fa262', .42)
s.rect(0, 510, W, 490, s.grad('#7CD0DA', '#127C93')); s.ripples(530, 980, n=40)
s.path('M400 690Q600 750 830 680Q800 750 610 754Q450 752 400 690Z', '#33231a'); s.line('M560 700L560 560', '#33231a', 12); s.circle(560, 545, 20, '#33231a'); s.path('M525 700L540 575L582 575L600 700Z', '#1A8FE3'); s.line('M590 590L690 500M585 600L640 790', '#5c4128', 8); s.path('M518 536Q560 500 604 536Z', '#E9C98A')
for x, y, k in ((200, 850, 1), (430, 920, 1.25), (800, 870, 1.1), (1010, 930, 1.3), (640, 965, 1)):
    s.add(f'<ellipse cx="{x}" cy="{y}" rx="{95*k}" ry="{24*k}" fill="#2f8b3a"/><ellipse cx="{x-8}" cy="{y-5}" rx="{80*k}" ry="{17*k}" fill="#55b13c"/>')
    for a in (-50, -25, 0, 25, 50): s.add(f'<path d="M{x} {y}Q{x-16*k} {y-34*k} {x} {y-62*k}Q{x+16*k} {y-34*k} {x} {y}Z" fill="{"#F47FA8" if a%50 else "#FFB3CC"}" transform="rotate({a} {x} {y})"/>')
s.save()

s = Scene('kovalam', ('#59B7EA', '#DFF5FB')); s.clouds(170, n=5); s.birds(380, 300)
s.rect(0, 520, W, 480, s.grad('#2BA3D4', '#0C6EA6'))
s.path('M1200 420Q1010 420 900 500Q800 570 640 590L640 660L1200 760Z', '#2E7D3B'); s.path('M640 590Q760 600 900 640L1200 720L1200 800L720 690Z', '#7a4a2c')
for x, h, l in ((960, 130, 16), (1060, 170, -14), (1150, 150, 12)): s.palm(x, 520, h, l, '#4b3622', '#1c6232', '#2b8242', .62)
s.path('M764 566L784 250L842 250L862 566Z', '#fff')
for i in range(3): y = 300 + i * 92; t = lambda q: 20 * (q - 250) / 316; s.path(f'M{f(784-t(y))} {y}L{f(842+t(y))} {y}L{f(842+t(y+46))} {y+46}L{f(784-t(y+46))} {y+46}Z', '#E0443A')
s.rect(770, 236, 86, 16, '#33383a', 6); s.rect(790, 190, 46, 48, '#FFE38A', 4); s.path('M780 192Q813 140 846 192Z', '#E0443A')
s.path('M0 1000L0 800Q260 690 560 760Q860 830 1200 800L1200 1000Z', s.grad('#F8DE9F', '#E9BC6B'))
s.line('M-20 782Q260 668 566 742Q860 812 1220 780', '#fff', 20, .9); s.line('M-20 730Q300 640 600 700Q860 750 1220 730', '#fff', 9, .55); s.ripples(560, 700, n=16)
for x, c in ((330, '#2DB31A'), (610, '#1A8FE3')):
    s.line(f'M{x} 930L{x+26} 790', '#fff', 9); s.path(f'M{x-90} 812Q{x+20} 690 {x+146} 838Q{x+30} 790 {x-90} 812Z', c); s.path(f'M{x-20} 797Q{x+12} 744 {x+30} 748Q{x+62} 760 {x+76} 812Q{x+30} 790 {x-20} 797Z', '#fff'); s.pill(x + 30, 918, 150, 22, '#fff')
s.save()

s = Scene('varkala', ('#FF9A62', '#FFE2A6')); s.sun(420, 440, 78, '#FFF0B8'); s.clouds(220, '#FFD6B0', .8)
s.rect(0, 540, W, 460, s.grad('#F0935C', '#1B5E86')); s.ripples(550, 860, '#FFF0B8', .6, 34, 420)
s.path('M1200 300L820 330Q770 340 760 400L700 560Q650 640 560 690L480 800L1200 1000Z', s.grad('#D8582F', '#7C2A1C'))
for d in ('M850 420Q830 560 740 690', 'M950 410Q940 580 860 760', 'M1060 420Q1060 620 1000 830', 'M1150 420Q1160 640 1130 860'): s.line(d, '#8f3320', 16, .55)
for y in (480, 580): s.line(f'M{770-(y-480)*.55} {y}Q980 {y-26} 1200 {y+16}', '#F08A52', 11, .6)
s.path('M1200 270Q960 280 800 330Q750 350 770 388Q820 366 860 400Q910 366 970 400Q1040 366 1090 402Q1150 376 1200 400Z', '#3E8B33')
for x, h, l in ((850, 190, -44), (950, 250, -30), (1070, 210, 20), (1150, 280, -26)): s.palm(x, 345, h, l, '#40301f', '#1b5a2d', '#2b7a3a', .82)
s.path('M0 1000L0 880Q260 830 500 790Q760 830 1200 930L1200 1000Z', '#F3CC86'); s.line('M-10 866Q260 816 490 776', '#fff', 16, .9)
s.save()

s = Scene('marari', ('#A9E0F2', '#FFF9E2')); s.sun(300, 260, 58, '#FFF0A8'); s.clouds(200, n=4)
s.rect(0, 500, W, 260, s.grad('#4CC3D3', '#1A93BC')); s.ripples(520, 690, n=20)
s.path('M0 1000L0 740Q400 690 700 716Q960 740 1200 700L1200 1000Z', s.grad('#FCE9B7', '#F0C97D')); s.line('M-10 728Q400 676 704 702Q960 724 1210 684', '#fff', 16, .95)
s.path('M330 800Q560 860 830 780L880 730Q850 880 590 890Q400 886 330 800Z', '#1A8FE3'); s.line('M338 806Q560 866 850 772', '#fff', 12); s.line('M430 860Q600 890 800 846', '#0d5d9b', 9); s.path('M372 900Q600 930 830 896Q600 960 372 900Z', '#C79A4E', 'opacity=".5"')
s.palm(130, 940, 640, 190, '#6a4a2a', '#1f7a35', '#34a043', 1.75); s.palm(1090, 930, 600, -170, '#6a4a2a', '#1f7a35', '#34a043', 1.7); s.palm(1160, 960, 430, -60, '#5a3e24', '#186029', '#277f39', 1.35)
s.save()

s = Scene('fort-kochi', ('#FFB36B', '#FFEBC0')); s.sun(380, 470, 86, '#FFF3C4'); s.birds(330, 250)
s.pill(60, 548, 300, 16, '#A3785A'); s.rect(120, 520, 46, 30, '#A3785A'); s.rect(260, 500, 10, 50, '#A3785A')
s.rect(0, 560, W, 440, s.grad('#F3A35E', '#1C5A72')); s.ripples(575, 930, '#FFF3C4', .6, 36, 380)
def net(x, y, k, c):
    p = lambda a, b: f'{f(x+a*k)} {f(y+b*k)}'
    s.path(f'M{p(-330,-210)}Q{p(-190,-60)} {p(-30,-250)}Q{p(-150,-300)} {p(-330,-210)}Z', '#FFF3D9', 'opacity=".5"')
    for t in range(1, 7): s.line(f'M{p(-330+t*43,-210-t*7)}Q{p(-250+t*24,-120-t*8)} {p(-190+t*8,-128)}', c, 2 * k, .55)
    s.line(f'M{p(-330,-210)}Q{p(-190,-60)} {p(-30,-250)}M{p(-180,-430)}L{p(-330,-210)}M{p(-180,-430)}L{p(-30,-250)}M{p(-180,-430)}L{p(-120,-280)}', c, 5 * k)
    s.line(f'M{p(120,30)}L{p(60,-330)}L{p(-180,-430)}M{p(0,30)}L{p(60,-330)}M{p(60,-330)}L{p(250,-30)}M{p(28,-140)}L{p(92,-140)}', c, 13 * k)
    for t in range(3): s.circle(x + (190 + t * 26) * k, y + (-96 + t * 38) * k, 12 * k, '#6d5a4b')
net(430, 660, .62, '#7a4a33'); net(790, 780, 1.25, '#3a2219')
s.path('M560 1000L600 810L1200 790L1200 1000Z', '#5b3a28'); s.rect(590, 796, 610, 20, '#7f5438', 6)
for i in range(6): s.rect(640 + i * 95, 814, 16, 186, '#3f281c')
s.palm(1130, 800, 520, -60, '#3a2a1c', '#1c5930', '#2c7a40', 1.4)
s.save()

s = Scene('thrissur', ('#FFD36B', '#FFF4CF')); s.circle(600, 400, 300, '#FFE79B'); s.circle(600, 400, 220, '#FFF0B8')
def roof(y, w, h, c, c2):
    s.path(f'M{600-w} {y}Q{600-w*.55} {y-h*.35} {600-w*.42} {y-h}L{600+w*.42} {y-h}Q{600+w*.55} {y-h*.35} {600+w} {y}Q600 {y+22} {600-w} {y}Z', c)
    for i in range(-5, 6): s.line(f'M{600+i*w*.075} {y-h+6}L{600+i*w*.165} {y-4}', c2, 5, .7)
s.rect(330, 560, 540, 210, '#F6E6C4'); s.rect(400, 420, 400, 120, '#F1DCB2')
for i in range(8): s.rect(424 + i * 46, 446, 26, 66, '#7a3b22', 4)
for i in range(7): s.rect(352 + i * 74, 600, 48, 150, '#7a3b22' if i != 3 else '#FFB93B', 8)
roof(590, 380, 90, '#A8452A', '#7d2f1c'); roof(440, 290, 130, '#BE5230', '#8c3620')
s.path('M520 322L560 240L640 240L680 322Z', '#A8452A'); 
for x in (565, 600, 635): s.line(f'M{x} 238L{x} 206', '#F2B01E', 10); s.circle(x, 200, 10, '#F2B01E')
s.path('M0 1000L0 780Q600 730 1200 780L1200 1000Z', s.grad('#D59B4C', '#A8662B'))
for i, (x, c) in enumerate(((210, '#E0443A'), (405, '#2DB31A'), (600, '#1A8FE3'), (795, '#F2387E'), (990, '#7A3FC0'))):
    y = 700 - (30 if i == 2 else 0)
    s.line(f'M{x} {y}L{x} 850', '#F2B01E', 9)
    s.path(f'M{x-88} {y}Q{x-80} {y-104} {x} {y-108}Q{x+80} {y-104} {x+88} {y}Z', c); s.path(f'M{x-30} {y}Q{x-28} {y-90} {x} {y-108}Q{x+28} {y-90} {x+30} {y}Z', '#fff', 'opacity=".28"')
    for j in range(8): s.circle(x - 77 + j * 22, y + 6, 9, '#F2B01E')
    s.circle(x, y - 116, 10, '#F2B01E')
    s.path(f'M{x-76} 1000Q{x-92} 846 {x} 838Q{x+92} 846 {x+76} 1000Z', '#3b3a3f'); s.path(f'M{x-60} 872Q{x-122} 850 {x-112} 936Q{x-100} 978 {x-62} 962Z', '#4c4a50'); s.path(f'M{x+60} 872Q{x+122} 850 {x+112} 936Q{x+100} 978 {x+62} 962Z', '#4c4a50')
    s.path(f'M{x-46} 856Q{x} 836 {x+46} 856L{x+20} 990Q{x} 1006 {x-20} 990Z', '#F2B01E')
    for r in range(4):
        for q in range(-(3 - r), 4 - r): s.circle(x + q * 13, 872 + r * 27, 5, '#FFE48E')
s.save()

s = Scene('thekkady', ('#9BD7DE', '#F6FBE3')); s.clouds(190, n=4); s.birds(700, 300)
s.ridge(440, 90, '#8FC4B0', 11); s.mist(450, 5, o=.6); s.ridge(520, 80, '#5BA678', 17); s.ridge(600, 50, '#2F7F4C', 5, 1.5)
for i in range(16): s.circle(30 + i * 78, 610 + (i * 29) % 24, 46 + (i * 17) % 26, '#256B40')
s.path('M0 1000L0 680Q600 640 1200 690L1200 1000Z', s.grad('#7CCBC0', '#1B6F78')); s.ripples(700, 980, n=34)
for x, y, h in ((250, 760, 190), (390, 730, 120), (900, 750, 170)):
    s.line(f'M{x} {y}L{x+6} {y-h}M{x+3} {y-h*.55}L{x+44} {y-h*.95}M{x+3} {y-h*.4}L{x-36} {y-h*.78}', '#4a3c32', 13); s.pill(x - 40, y - 2, 86, 7, '#fff', .5)
s.path('M420 1000Q560 850 900 850Q1080 850 1200 890L1200 1000Z', s.grad('#8FD03A', '#3E9A2A'))
s.elephant(720, 912, 1.2, '#4b5458', '#394145'); s.elephant(985, 916, .66, '#5d676b', '#475054')
for i in range(26): x = 480 + i * 28; s.line(f'M{x} 1000Q{x-6} 960 {x-14+(i%3)*12} {940-(i%4)*8}', '#2c7f22', 7)
s.save()
