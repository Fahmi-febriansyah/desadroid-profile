<?php
if (!isset($csrfToken) || !isset($formData)) {
    http_response_code(403);
    exit('Forbidden');
}

$presetCategories = [
    'Web Development',
    'Mobile Apps',
    'IoT & Monitoring',
    'UI/UX Design',
    'E-Commerce',
    'System Architecture',
    'Custom Software',
];
if (!empty($formData['category']) && !in_array($formData['category'], $presetCategories, true)) {
    $presetCategories[] = $formData['category'];
}
$showLink = intval($formData['show_link'] ?? 1);
$isPublic = intval($formData['is_public'] ?? 1);
?>
<form method="POST" enctype="multipart/form-data" class="form-card">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
        <div class="form-group">
            <label for="projTitle">Judul Proyek *</label>
            <input type="text" id="projTitle" name="title" required placeholder="Contoh: Sistem Manajemen Logistik PT. Warna" value="<?= htmlspecialchars($formData['title'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="projSlug">Slug URL (otomatis jika dikosongkan)</label>
            <input type="text" id="projSlug" name="slug" placeholder="sistem-manajemen-logistik" value="<?= htmlspecialchars($formData['slug'] ?? '') ?>">
            <small style="color:var(--adm-muted);">URL halaman detail: <code>/proyek/slug-proyek</code></small>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:1rem;">
        <div class="form-group">
            <label for="projCat">Kategori *</label>
            <select id="projCat" name="category" required>
                <?php foreach ($presetCategories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat) ?>" <?= ($formData['category'] ?? '') === $cat ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="projClient">Nama Klien / Sektor (Opsional)</label>
            <input type="text" id="projClient" name="client_name" placeholder="Contoh: Intime Furniture" value="<?= htmlspecialchars($formData['client_name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="projProgress">Progres (0–100%)</label>
            <input type="number" id="projProgress" name="progress" min="0" max="100" value="<?= (int)($formData['progress'] ?? 100) ?>">
        </div>

        <div class="form-group">
            <label for="projOrder">Urutan Tampil</label>
            <input type="number" id="projOrder" name="order_num" min="0" value="<?= (int)($formData['order_num'] ?? 1) ?>">
        </div>
    </div>

    <div class="form-group">
        <label for="projImage">Gambar Cover / Screenshot Proyek</label>
        <?php if (!empty($existingImageUrl)): ?>
            <div style="margin-bottom:.65rem;">
                <img src="<?= htmlspecialchars($existingImageUrl) ?>" alt="Cover saat ini" style="max-width:260px;max-height:160px;border-radius:10px;border:1px solid var(--adm-line);display:block;">
                <small style="color:var(--adm-muted);">Biarkan kosong jika tetap memakai gambar ini.</small>
            </div>
        <?php endif; ?>
        <input type="file" id="projImage" name="image" accept="image/*">
        <small style="color:var(--adm-muted);">Format: JPG, PNG, WEBP, GIF (Maks 5MB).</small>
        <div id="coverPreview" style="margin-top:.75rem;"></div>
    </div>

    <div class="form-group">
        <label for="projDesc">Ringkasan Singkat (Ditampilkan di Kartu Beranda &amp; Daftar Proyek) *</label>
        <textarea id="projDesc" name="description" rows="3" required placeholder="Jelaskan secara singkat apa proyek ini dan masalah apa yang diselesaikan..."><?= htmlspecialchars($formData['description'] ?? '') ?></textarea>
    </div>

    <div class="form-group">
        <label for="projDetails">Penjelasan Lengkap &amp; Studi Kasus (Halaman Detail)</label>
        <textarea id="projDetails" name="details" rows="11" placeholder="Tulis penjelasan detail: latar belakang, alur kerja sistem, solusi yang dibangun, dan dampaknya..."><?= htmlspecialchars($formData['details'] ?? '') ?></textarea>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
        <div class="form-group">
            <label for="projFeatures">Fitur Utama (1 fitur per baris, opsional)</label>
            <textarea id="projFeatures" name="features" rows="4" placeholder="Dashboard analitik real-time&#10;Integrasi pembayaran otomatis Xendit&#10;Manajemen hak akses multi-role"><?= htmlspecialchars($formData['features'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label for="projTech">Teknologi Digunakan (Pisahkan dengan koma, opsional)</label>
            <input type="text" id="projTech" name="tech_stack" placeholder="PHP 8, MySQL, Tailwind CSS, Xendit API" value="<?= htmlspecialchars($formData['tech_stack'] ?? '') ?>">
            <small style="color:var(--adm-muted);">Ditampilkan sebagai badge teknologi di sidebar detail proyek.</small>
        </div>
    </div>

    <!-- Pengaturan Direct Link & Privasi Klien -->
    <div style="background:var(--adm-cream);border:1.5px solid rgba(31,95,224,.22);border-radius:14px;padding:1.2rem;margin:1.25rem 0;">
        <h4 style="margin-bottom:.75rem;font-size:1rem;">Pengaturan Direct Link &amp; Privasi</h4>

        <div class="form-group" style="margin-bottom:.85rem;">
            <label>Mode Tautan Direct ke Website/Aplikasi</label>
            <div style="display:flex;flex-wrap:wrap;gap:1rem;margin-top:.35rem;">
                <label style="display:inline-flex;align-items:center;gap:.45rem;font-weight:600;cursor:pointer;">
                    <input type="radio" name="show_link" value="1" <?= $showLink === 1 ? 'checked' : '' ?> style="width:auto;">
                    <span>Tampilkan Direct Link (Ada URL Live / Demo)</span>
                </label>
                <label style="display:inline-flex;align-items:center;gap:.45rem;font-weight:600;cursor:pointer;">
                    <input type="radio" name="show_link" value="0" <?= $showLink === 0 ? 'checked' : '' ?> style="width:auto;">
                    <span>Tanpa Direct Link (Mode Privat / Klien Tidak Ingin Dilink)</span>
                </label>
            </div>
            <small style="color:var(--adm-muted);">Jika memilih <strong>Tanpa Direct Link</strong>, pengunjung tetap bisa membaca penjelasan detail proyek tanpa melihat tautan URL aplikasi aslinya.</small>
        </div>

        <div id="directLinkFields" style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="form-group" style="margin-bottom:0;">
                <label for="projLink">URL Website / Demo (Opsional)</label>
                <input type="url" id="projLink" name="link" placeholder="https://contoh-proyek.com" value="<?= htmlspecialchars($formData['link'] ?? '') ?>">
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label for="projCode">URL Repository / Dokumentasi (Opsional)</label>
                <input type="url" id="projCode" name="code_link" placeholder="https://github.com/..." value="<?= htmlspecialchars($formData['code_link'] ?? '') ?>">
            </div>
        </div>

        <div class="form-group" style="margin-top:1rem;margin-bottom:0;">
            <label style="display:inline-flex;align-items:center;gap:.5rem;cursor:pointer;">
                <input type="checkbox" name="is_public" value="1" <?= $isPublic === 1 ? 'checked' : '' ?> style="width:auto;">
                <span>Tampilkan proyek ini di halaman publik website</span>
            </label>
            <small style="color:var(--adm-muted);">Hilangkan centang jika proyek masih draft internal dan tidak ingin tampil sama sekali di website.</small>
        </div>
    </div>

    <div style="display:flex;gap:.85rem;flex-wrap:wrap;">
        <button type="submit" class="btn btn-primary"><?= htmlspecialchars($submitLabel ?? 'Simpan Proyek') ?></button>
        <a href="./list.php" class="btn btn-secondary">Batal</a>
    </div>
</form>

<style>
@media (max-width: 900px) {
    form div[style*="grid-template-columns:1fr 1fr 1fr 1fr"],
    form div[style*="grid-template-columns:1fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script src="https://cdn.tiny.cloud/1/an81at2fwzw7pk20qfbfqkseev026w2p450knfid3d53yz1p/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
    selector: 'textarea[name="details"]',
    plugins: 'anchor autolink charmap codesample image link lists searchreplace table visualblocks wordcount',
    toolbar: 'undo redo | blocks | bold italic underline | link image table | bullist numlist | removeformat',
    height: 360,
    menubar: false,
    branding: false,
    promotion: false,
    images_upload_url: '../artikel/upload_handler.php',
    relative_urls: false,
    remove_script_host: false,
    convert_urls: true,
    setup: function (editor) {
        editor.on('change', function () { editor.save(); });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const imgInput = document.getElementById('projImage');
    const preview  = document.getElementById('coverPreview');
    if (imgInput && preview) {
        imgInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) { preview.innerHTML = ''; return; }
            const reader = new FileReader();
            reader.onload = function (ev) {
                preview.innerHTML = '<img src="' + ev.target.result + '" style="max-width:260px;max-height:160px;border-radius:10px;border:1px solid var(--adm-line);">';
            };
            reader.readAsDataURL(file);
        });
    }

    const linkFields = document.getElementById('directLinkFields');
    const radios = document.querySelectorAll('input[name="show_link"]');
    function syncDirectFields() {
        const checked = document.querySelector('input[name="show_link"]:checked');
        if (!linkFields || !checked) return;
        const isPublicLink = checked.value === '1';
        linkFields.style.opacity = isPublicLink ? '1' : '0.45';
        linkFields.querySelectorAll('input').forEach(inp => { inp.readOnly = !isPublicLink; });
    }
    radios.forEach(r => r.addEventListener('change', syncDirectFields));
    syncDirectFields();
});
</script>
