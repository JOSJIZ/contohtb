<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= esc($title ?? 'ContohTB') ?> · Kelas 12 D4</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <style type="text/tailwindcss">
    @theme {
      --font-sans: "Poppins", ui-sans-serif, system-ui, sans-serif;
      --color-accent: #f7b56d;
    }
    body { background: #0e1d2b; color: #f1f6ff; }
    .card { @apply rounded-2xl border border-white/10 bg-white/5 backdrop-blur; }
    .input { @apply w-full rounded-lg border border-white/15 bg-white/5 px-3 py-2 text-sm text-white placeholder-white/40 outline-none focus:border-accent focus:ring-2 focus:ring-accent/30; }
    .btn { @apply inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium transition; }
    .btn-primary { @apply bg-accent text-slate-900 hover:brightness-110; }
    .btn-ghost { @apply border border-white/15 text-white/80 hover:bg-white/10; }
  </style>
</head>
<body class="min-h-screen font-sans">
  <header class="sticky top-0 z-10 border-b border-white/10 bg-[#0e1d2b]/80 backdrop-blur">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
      <a href="<?= site_url('siswa') ?>" class="text-lg font-bold">Contoh<span class="text-accent">TB</span></a>
      <div class="flex gap-1 text-sm">
        <a href="<?= site_url('/') ?>" class="rounded-lg px-3 py-2 text-white/70 hover:bg-white/10">Portofolio</a>
        <a href="<?= site_url('siswa') ?>" class="rounded-lg bg-white/10 px-3 py-2 text-white">Data Siswa</a>
      </div>
    </nav>
  </header>

  <main class="mx-auto max-w-6xl px-4 py-8">
    <?php if (session()->getFlashdata('success')): ?>
      <div class="mb-6 rounded-lg border border-emerald-400/30 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200">
        <?= esc(session()->getFlashdata('success')) ?>
      </div>
    <?php endif ?>
    <?php if ($errors = session()->getFlashdata('errors')): ?>
      <div class="mb-6 rounded-lg border border-rose-400/30 bg-rose-400/10 px-4 py-3 text-sm text-rose-200">
        <ul class="list-inside list-disc"><?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul>
      </div>
    <?php endif ?>

    <?= $this->renderSection('content') ?>
  </main>

  <footer class="py-6 text-center text-xs text-white/40">&copy; <?= date('Y') ?> Kelas 12 D4 · CodeIgniter <?= CodeIgniter\CodeIgniter::CI_VERSION ?></footer>
</body>
</html>
