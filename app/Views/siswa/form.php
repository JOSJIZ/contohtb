<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$edit   = $row !== null;
$action = $edit ? site_url('siswa/update/' . $row['id']) : site_url('siswa/store');
$val    = static fn (string $f, $default = '') => old($f, $row[$f] ?? $default);
?>

<div class="mx-auto max-w-2xl">
  <a href="<?= site_url('siswa') ?>" class="text-sm text-white/60 hover:text-white">&larr; Kembali</a>
  <h1 class="mb-6 mt-2 text-2xl font-bold"><?= esc($title) ?></h1>

  <form method="post" action="<?= $action ?>" class="card space-y-5 p-6">
    <?= csrf_field() ?>

    <div class="grid gap-5 sm:grid-cols-2">
      <label class="block">
        <span class="mb-1 block text-sm text-white/70">NIS *</span>
        <input name="nis" value="<?= esc($val('nis')) ?>" required class="input" placeholder="2026001" />
      </label>
      <label class="block">
        <span class="mb-1 block text-sm text-white/70">Kelas *</span>
        <input name="kelas" value="<?= esc($val('kelas', '12 D4')) ?>" required class="input" />
      </label>
    </div>

    <label class="block">
      <span class="mb-1 block text-sm text-white/70">Nama Lengkap *</span>
      <input name="nama" value="<?= esc($val('nama')) ?>" required class="input" placeholder="Nama siswa" />
    </label>

    <div class="grid gap-5 sm:grid-cols-2">
      <div>
        <span class="mb-1 block text-sm text-white/70">Jenis Kelamin *</span>
        <div class="flex gap-4 pt-2 text-sm">
          <?php foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $k => $label): ?>
            <label class="flex items-center gap-2">
              <input type="radio" name="jenis_kelamin" value="<?= $k ?>" <?= $val('jenis_kelamin', 'L') === $k ? 'checked' : '' ?> class="accent-[#f7b56d]" />
              <?= $label ?>
            </label>
          <?php endforeach ?>
        </div>
      </div>
      <label class="block">
        <span class="mb-1 block text-sm text-white/70">No. HP</span>
        <input name="no_hp" value="<?= esc($val('no_hp')) ?>" class="input" placeholder="08xxxxxxxxxx" />
      </label>
    </div>

    <label class="block">
      <span class="mb-1 block text-sm text-white/70">Alamat</span>
      <textarea name="alamat" rows="3" class="input"><?= esc($val('alamat')) ?></textarea>
    </label>

    <div class="flex justify-end gap-2 pt-2">
      <a href="<?= site_url('siswa') ?>" class="btn btn-ghost">Batal</a>
      <button class="btn btn-primary"><?= $edit ? 'Simpan Perubahan' : 'Simpan' ?></button>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
