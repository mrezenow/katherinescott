"""Turn a membership logo into the tonal, embossed version used on the slate footer.

    pip install numpy scipy opencv-python-headless pillow
    python3 tools/emboss-logo.py logo.png wp-content/plugins/ks-private-travel/assets/logos/aito.webp 122

The third argument is the display width in CSS pixels; the file is made at three times
that. White and transparent areas become see-through, everything else becomes one raised
shape. Every shape and number stays where it is: only colour, relief and edges change.
"""
import sys
import cv2,numpy as np
from PIL import Image
from scipy import ndimage as nd

FACE=(0x8f,0x99,0x9f)   # just over 3:1 against the footer slate, #40484d
S=3

def mask(path):
    a=cv2.imread(path,cv2.IMREAD_UNCHANGED).astype(np.float32)
    al=a[...,3]/255 if a.shape[2]==4 else 1
    m=al*np.clip((255-a[...,:3].min(2))/200,0,1)
    m=cv2.resize(m,None,fx=2,fy=2,interpolation=cv2.INTER_CUBIC)
    b=m>.5
    for inv in (False,True):            # drop specks, then pinholes
        l,_=nd.label(b^inv); bad=np.bincount(l.ravel())<400; bad[0]=False
        b=b^bad[l]
    m=np.clip((cv2.GaussianBlur(b.astype(np.float32),(0,0),4)-.5)*4+.5,0,1)   # smooth ragged edges
    ys,xs=np.where(m>.5)
    return m[ys.min():ys.max()+1,xs.min():xs.max()+1]

def emboss(m,w,face):
    pad=3*S
    a=cv2.resize(m,(w*S-2*pad,round((w*S-2*pad)*m.shape[0]/m.shape[1])),interpolation=cv2.INTER_AREA)
    a=np.pad(a,pad)
    G=lambda x,s:cv2.GaussianBlur(x,(0,0),s*S)
    sh=lambda x,d:cv2.warpAffine(x,np.float32([[1,0,d*S],[0,1,d*S]]),x.shape[::-1])
    # light from the top left: bevel from the slope of the softened shape
    b=G(a,.55); bevel=np.clip((sh(b,.45)-sh(b,-.45))*-1,-1,1)      # + on lit edges
    y=np.linspace(1,0,a.shape[0])[:,None]
    rgb=np.array(face,np.float32)[None,None]*(1+.06*(y[...,None]-.5))
    k=bevel[...,None]
    rgb=np.where(k>0,rgb+(np.array([250,246,238])-rgb)*k*.75,rgb*(1+k*.5))
    sha=np.clip(G(sh(a,1.0),.8)*.62,0,1); hi=np.clip(G(sh(a,-.6),.35)*.30,0,1)
    # stack: shadow, highlight, face
    out=np.zeros(a.shape+(3,)); al=np.zeros(a.shape)
    for c,p in ((np.array([18,22,25.]),sha),(np.array([255,255,255.]),hi*(1-a)),(rgb,a)):
        na=p+al*(1-p); out=(c*p[...,None]+out*(al*(1-p))[...,None])/np.maximum(na,1e-6)[...,None]; al=na
    return np.dstack([np.clip(out,0,255)[...,::-1],al*255]).round().astype(np.uint8)

if __name__=='__main__':
    o=emboss(mask(sys.argv[1]),int(sys.argv[3]),FACE)
    Image.fromarray(cv2.cvtColor(o,cv2.COLOR_BGRA2RGBA)).save(sys.argv[2],quality=85,alpha_quality=85,method=6)
    print(sys.argv[2],'display size',o.shape[1]/S,'x',round(o.shape[0]/S,1))
