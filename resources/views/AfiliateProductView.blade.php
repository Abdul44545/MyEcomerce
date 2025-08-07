<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Affiliate Product Details</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* =========================
   Affiliate View (scoped)
   Prefix: affv-
   ========================= */
.affv-card{
  --affv-border:#e5e7eb;
  --affv-soft:#f1f5f9;
  --affv-bg:#ffffff;
  --affv-text:#0f172a;
  --affv-muted:#6b7280;
  --affv-primary:#3b82f6;
  --affv-primary-dark:#2563eb;
  --affv-success:#10b981;

  display:flex; gap:24px;
  background:var(--affv-bg);
  border:1px solid var(--affv-border);
  border-radius:12px;
  box-shadow:0 6px 18px rgba(0,0,0,.06);
  padding:20px;
  max-width:900px;
}

.affv-left{flex:0 0 380px; max-width:380px}
.affv-right{flex:1; min-width:260px}

.affv-imagewrap{
  background:var(--affv-soft);
  border:1px solid var(--affv-border);
  border-radius:12px;
  padding:18px;
}
.affv-img{
  display:block; width:100%; height:320px;
  object-fit:contain; border-radius:8px;
  transition:transform .25s ease;
}
.affv-img:hover{ transform:scale(1.02); }

.affv-title{
  margin:0 0 10px 0; font-size:22px;
  color:var(--affv-text); line-height:1.25;
  font-weight:800;
}
.affv-badge{
  display:inline-block; margin-left:8px;
  background:var(--affv-success); color:#fff;
  font-size:12px; padding:4px 8px; border-radius:6px;
  font-weight:700;
}

.affv-row{ display:flex; align-items:center; gap:10px; margin:8px 0; }
.affv-label{ color:var(--affv-muted); font-weight:600; min-width:110px; }
.affv-price{ color:var(--affv-primary); font-weight:800; font-size:18px; }
.affv-chip{
  background:#e0f2fe; color:#0369a1;
  padding:4px 10px; border-radius:999px; font-weight:700; font-size:12px;
}

.affv-desc{ margin-top:10px; color:#334155; line-height:1.55; display:flex; gap:10px; }

.affv-linkbox{
  margin-top:18px; border:1px dashed #cbd5e1;
  border-radius:10px; padding:14px;
  background:#fafbff;
}
.affv-linkhead{
  font-size:12px; text-transform:uppercase; letter-spacing:.6px;
  color:#64748b; margin-bottom:8px; font-weight:700;
}
.affv-link{
  background:var(--affv-soft); padding:10px;
  border:1px solid var(--affv-border);
  border-radius:8px; font-family:monospace;
  font-size:13px; word-break:break-all;
}

.affv-copy{
  margin-top:10px; background:var(--affv-primary); color:#fff;
  border:none; padding:8px 14px; border-radius:8px;
  cursor:pointer; font-size:14px; font-weight:600;
  display:inline-flex; align-items:center; gap:6px;
  transition:background .2s ease, transform .2s ease;
}
.affv-copy:hover{ background:var(--affv-primary-dark); transform:translateY(-1px); }
.affv-copy svg{ stroke:currentColor; }

@media(max-width:768px){
  .affv-card{ flex-direction:column; }
  .affv-left{ max-width:100%; }
}
</style>
</head>
<body>

<div class="affv-card">
  <div class="affv-left">
    <div class="affv-imagewrap">
      <img src="{{asset('storage/'. $product->product->image1)}}"
           alt="Smart Bluetooth Headphones" class="affv-img">
    </div>
  </div>

  <div class="affv-right">
    <h2 class="affv-title">
     {{$product->product->name}}
      <span class="affv-badge">Bestseller</span>
    </h2>

    <div class="affv-row">
      <span class="affv-label">Price:</span>
      <span class="affv-price">{{$product->product->Price}}</span>
    </div>

    <div class="affv-row">
      <span class="affv-label">Commission:</span>
      <span class="affv-chip"> ${{$product->Afiliatar_value}}</span>
    </div>

    <div class="affv-desc">
      <span class="affv-label">Description:</span>
      <span>
       {{$product->CampaignDiscription}}
      </span>
    </div>

    <div class="affv-linkbox">
      <div class="affv-linkhead">Your Affiliate Link</div>
      <div class="affv-link" id="affv-link">
       {{$affiliateLink}} 
      </div>
      <button type="button" class="affv-copy" onclick="affvCopyLink(this, '#affv-link')">
        <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
          <rect x="9" y="9" width="13" height="13" rx="2" ry="2" fill="none" stroke="currentColor" stroke-width="2"></rect>
          <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" fill="none" stroke="currentColor" stroke-width="2"></path>
        </svg>
        Copy Link
      </button>
    </div>
  </div>
</div>

<script>
function affvCopyLink(btn, selector){
  const link = document.querySelector(selector).innerText.trim();
  navigator.clipboard.writeText(link).then(()=>{
    btn.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
      <polyline points="20 6 9 17 4 12" fill="none" stroke="currentColor" stroke-width="2"></polyline>
    </svg> Copied!`;
    setTimeout(()=>{
      btn.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
        <rect x="9" y="9" width="13" height="13" rx="2" ry="2" fill="none" stroke="currentColor" stroke-width="2"></rect>
        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" fill="none" stroke="currentColor" stroke-width="2"></path>
      </svg> Copy Link`;
    }, 2000);
  });
}
</script>

</body>
</html>
