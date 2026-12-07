<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-bold">Data Siswa</h1>
    <p class="text-sm text-white/60">Kelola data siswa Kelas 12 D4.</p>
  </div>
  <a href="<?= site_url('siswa/create') ?>" class="btn btn-primary">+ Tambah Siswa</a>
</div>

<div class="mb-6 grid gap-4 sm:grid-cols-3">
  <div class="card p-5"><p class="text-sm text-white/60">Total Siswa</p><p class="text-3xl font-bold text-accent"><?= $total ?></p></div>
  <div class="card p-5"><p class="text-sm text-white/60">Laki-laki</p><p class="text-3xl font-bold"><?= $jmlL ?></p></div>
  <div class="card p-5"><p class="text-sm text-white/60">Perempuan</p><p class="text-3xl font-bold"><?= $jmlP ?></p></div>
</div>

<div class="card overflow-hidden">
  <form method="get" action="<?= site_url('siswa') ?>" class="flex gap-2 border-b border-white/10 p-4">
    <input type="search" name="q" value="<?= esc($q) ?>" placeholder="Cari nama, NIS, atau alamat…" class="input" />
    <button class="btn btn-ghost">Cari</button>
    <?php if ($q !== ''): ?><a href="<?= site_url('siswa') ?>" class="btn btn-ghost">Reset</a><?php endif ?>
  </form>

  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm">
      <thead class="bg-white/5 text-xs uppercase tracking-wide text-white/60">
        <tr>
          <th class="px-4 py-3">No</th><th class="px-4 py-3">NIS</th><th class="px-4 py-3">Nama</th>
          <th class="px-4 py-3">L/P</th><th class="px-4 py-3">Kelas</th><th class="px-4 py-3">No. HP</th>
          <th class="px-4 py-3">Alamat</th><th class="px-4 py-3 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-white/5">
        <?php if (empty($siswa)): ?>
          <tr><td colspan="8" class="px-4 py-10 text-center text-white/50">Belum ada data siswa.</td></tr>
        <?php endif ?>
        <?php $no = 1 + ($pager->getCurrentPage() - 1) * $pager->getPerPage(); foreach ($siswa as $s): ?>
          <tr class="hover:bg-white/5">
            <td class="px-4 py-3 text-white/50"><?= $no++ ?></td>
            <td class="px-4 py-3 font-mono"><?= esc($s['nis']) ?></td>
            <td class="px-4 py-3 font-medium"><?= esc($s['nama']) ?></td>
            <td class="px-4 py-3">
              <span class="rounded-full px-2 py-0.5 text-xs <?= $s['jenis_kelamin'] === 'L' ? 'bg-sky-400/15 text-sky-200' : 'bg-pink-400/15 text-pink-200' ?>">
                <?= $s['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?>
              </span>
            </td>
            <td class="px-4 py-3"><?= esc($s['kelas']) ?></td>
            <td class="px-4 py-3"><?= esc($s['no_hp'] ?: '-') ?></td>
            <td class="max-w-[200px] truncate px-4 py-3 text-white/70"><?= esc($s['alamat'] ?: '-') ?></td>
            <td class="px-4 py-3">
              <div class="flex justify-end gap-2">
                <a href="<?= site_url('siswa/edit/' . $s['id']) ?>" class="rounded-md border border-white/15 px-3 py-1 text-xs hover:bg-white/10">Edit</a>
                <form method="post" action="<?= site_url('siswa/delete/' . $s['id']) ?>" onsubmit="return confirm('Hapus data <?= esc($s['nama'], 'js') ?>?')">
                  <?= csrf_field() ?>
                  <button class="rounded-md border border-rose-400/30 px-3 py-1 text-xs text-rose-200 hover:bg-rose-400/10">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>

  <?php if ($pager->getPageCount() > 1): ?>
    <div class="flex justify-center border-t border-white/10 p-4 text-sm [&_ul]:flex [&_ul]:gap-1 [&_a]:block [&_a]:rounded-md [&_a]:px-3 [&_a]:py-1 [&_a:hover]:bg-white/10 [&_.active_a]:bg-accent [&_.active_a]:text-slate-900">
      <?= $pager->links() ?>
    </div>
  <?php endif ?>
</div>

<?= $this->endSection() ?>
