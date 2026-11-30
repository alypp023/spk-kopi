<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekomendasi Kopi RTD</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-950 text-stone-100">
<main class="mx-auto max-w-6xl px-5 py-10 lg:py-16">
    <div class="grid gap-10 lg:grid-cols-[1.1fr_.9fr] lg:items-center">
        <section>
            <span class="rounded-full border border-amber-400/30 bg-amber-400/10 px-3 py-1 text-sm text-amber-300">SPK • Metode MOORA</span>
            <h1 class="mt-6 text-4xl font-bold tracking-tight sm:text-6xl">Temukan kopi RTD yang cocok untukmu.</h1>
            <p class="mt-5 max-w-xl text-lg leading-8 text-stone-400">Bandingkan 15 produk berdasarkan estimasi residu kafein saat tidur, gula, volume, protein, dan harga.</p>
            <p class="mt-6 text-sm text-stone-500">Data produk bersifat statis dan tidak memerlukan database.</p>
        </section>
        <section class="rounded-3xl border border-stone-800 bg-stone-900 p-6 shadow-2xl sm:p-8">
            <h2 class="text-2xl font-semibold">Atur skenario</h2>
            <p class="mt-2 text-sm text-stone-400">Isi waktu minum dan waktu tidur untuk melihat rekomendasi.</p>
            <?php if (!empty($error)): ?><div class="mt-5 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-300"><?= esc($error) ?></div><?php endif; ?>
            <form action="<?= site_url('rekomendasi/proses') ?>" method="post" class="mt-6 space-y-5">
                <?= csrf_field() ?>
                <label class="block"><span class="mb-2 block text-sm font-medium">Profil toleransi</span><select name="toleransi" class="w-full rounded-xl border border-stone-700 bg-stone-950 px-4 py-3 outline-none focus:border-amber-400"><option value="pemula" <?= ($input['toleransi'] ?? '') === 'pemula' ? 'selected' : '' ?>>Pemula · maksimal 50 mg</option><option value="terbiasa" <?= ($input['toleransi'] ?? '') === 'terbiasa' ? 'selected' : '' ?>>Terbiasa · maksimal 100 mg</option><option value="kebal" <?= ($input['toleransi'] ?? '') === 'kebal' ? 'selected' : '' ?>>Kebal · maksimal 150 mg</option></select></label>
                <div class="grid gap-5 sm:grid-cols-2"><label class="block"><span class="mb-2 block text-sm font-medium">Jam minum</span><input type="time" name="jam_minum" value="<?= esc($input['jam_minum'] ?? '20:00') ?>" required class="w-full rounded-xl border border-stone-700 bg-stone-950 px-4 py-3 outline-none focus:border-amber-400"></label><label class="block"><span class="mb-2 block text-sm font-medium">Jam tidur</span><input type="time" name="jam_tidur" value="<?= esc($input['jam_tidur'] ?? '23:00') ?>" required class="w-full rounded-xl border border-stone-700 bg-stone-950 px-4 py-3 outline-none focus:border-amber-400"></label></div>
                <label class="block"><span class="mb-2 block text-sm font-medium">Waktu paruh kafein (jam)</span><input type="number" name="waktu_paruh" value="<?= esc($input['waktu_paruh'] ?? 5) ?>" min="0.1" step="0.1" required class="w-full rounded-xl border border-stone-700 bg-stone-950 px-4 py-3 outline-none focus:border-amber-400"></label>
                <button class="w-full rounded-xl bg-amber-400 px-5 py-3.5 font-bold text-stone-950 transition hover:bg-amber-300">Buat rekomendasi →</button>
            </form>
        </section>
    </div>
    <div class="mt-8 flex gap-5 text-sm"><a href="<?= site_url('produk') ?>" class="text-amber-300">Lihat data produk →</a><a href="<?= site_url('perhitungan') ?>" class="text-amber-300">Contoh perhitungan MOORA →</a></div><footer class="mt-16 border-t border-stone-800 pt-6 text-sm text-stone-500">Estimasi pendukung keputusan, bukan saran medis.</footer>
</main>
</body>
</html>
