<?php

include '../vendor/autoload.php';
?>
<!doctype html>
<html lang="en">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="../dist/assets/css/progress.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
      integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w=="
      crossorigin="anonymous"/>

<style>
  :root { color-scheme: light; }
  body { margin: 0; background: #f8fafc; color: #0f172a; font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif; }
  .container { width: min(1120px, calc(100% - 40px)); margin-inline: auto; }
  .row { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; }
  .mb-3 { margin-bottom: 1rem; }
  .mb-5 { margin-bottom: 3rem; }
  .mt-3 { margin-top: 1rem; }
  .mb-2 { margin-bottom: .5rem; }
  .mb-0 { margin-bottom: 0; }
  .text-secondary { color: #64748b; }
  .small { font-size: .875rem; }
  .demo-header { padding: 3.5rem 0 2.25rem; background: linear-gradient(135deg, #eff6ff 0%, #fff 60%, #f5f3ff 100%); border-bottom: 1px solid #e2e8f0; }
  .demo-header h1 { letter-spacing: -0.035em; font-weight: 800; }
  .demo-badge { display: inline-flex; align-items: center; padding: 0.35rem 0.65rem; border: 1px solid #bfdbfe; border-radius: 999px; background: rgba(255,255,255,.78); color: #1d4ed8; font-size: .78rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
  .demo-section { padding: 2.25rem 0; border-bottom: 1px solid #e2e8f0; }
  .demo-section:last-child { border-bottom: 0; }
  .demo-card { height: 100%; border: 1px solid #e2e8f0; border-radius: 16px; background: #fff; box-shadow: 0 10px 30px rgba(15,23,42,.055); overflow: hidden; }
  .demo-card-header { display: flex; align-items: center; justify-content: space-between; min-height: 54px; padding: 0.85rem 1rem; border-bottom: 1px solid #edf2f7; }
  .demo-card-header code { color: #64748b; font-size: .78rem; }
  .demo-card-body { min-height: 132px; display: grid; place-items: center; padding: 1.25rem; background: linear-gradient(180deg, #fff 0%, #fbfdff 100%); }
  .section-heading { display: flex; align-items: end; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem; }
  .section-heading h2 { margin: 0; font-size: clamp(1.25rem, 2vw, 1.5rem); letter-spacing: -.02em; }
  pre { margin: 0 0 1.25rem; padding: 1rem; border: 1px solid #e2e8f0; border-radius: 12px; background: #0f172a; color: #dbeafe; overflow-x: auto; }
  pre code { color: inherit; font-size: .82rem; }
  .bg-light { background: #f1f5f9 !important; }
  .container-spinner { min-height: 132px; display: grid; place-items: center; }
  @media (max-width: 899px) { .row { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 599px) {
    .container { width: min(100% - 24px, 1120px); }
    .row { grid-template-columns: 1fr; }
    .demo-header { padding-top: 2.25rem; }
    .section-heading { align-items: start; }
  }
</style>

<body>
<section class="demo-header">
    <div class="container">
        <span class="demo-badge">Component library</span>
        <h1 class="mt-3 mb-2">Progress</h1>
        <p class="text-secondary mb-0">Clean, accessible progress indicators for modern PHP applications.</p>
    </div>
</section>

<hr/>

<?php include('_progress_stepper.php'); ?>

<hr/>

<?php include('spinners/index.php'); ?>
<hr/>

<?php include('loaders/index.php'); ?>
</body>
</html>