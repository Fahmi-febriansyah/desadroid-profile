<?php
$page_title = 'Kirim WhatsApp';
require_once '../../config/db.php';
require_once '../includes/header.php';
require_once '../../config/whatsapp.php';

$waCfg = getWhatsAppConfig();
$gowaReady = $waCfg['base_url'] !== '' && $waCfg['password'] !== '';

$prefillTo        = trim($_GET['to'] ?? '');
$prefillName      = trim($_GET['name'] ?? '');
$prefillContactId = isset($_GET['contact_id']) ? intval($_GET['contact_id']) : 0;

$contacts = [];
$waHistory = [];
$dbWarning = '';

if ($pdo) {
    try {
        ensureSentWhatsappTable($pdo);
        $contacts = $pdo->query("
            SELECT id, name, email, phone, status, created_at
            FROM contact_messages
            WHERE phone IS NOT NULL AND phone != ''
            ORDER BY created_at DESC
            LIMIT 30
        ")->fetchAll();

        $waHistory = $pdo->query("
            SELECT w.*, u.full_name AS sender_name
            FROM sent_whatsapp w
            LEFT JOIN admin_users u ON w.sent_by = u.id
            ORDER BY w.created_at DESC
            LIMIT 15
        ")->fetchAll();
    } catch (Exception $e) {
        $dbWarning = 'Riwayat WhatsApp belum dapat dimuat: ' . $e->getMessage();
    }
}
?>

<style>
.wa-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.08fr) minmax(0, 0.92fr);
    gap: 1.5rem;
    align-items: start;
    margin-bottom: 1.75rem;
}
@media (max-width: 1024px) {
    .wa-grid { grid-template-columns: 1fr; }
}
.wa-card-body { padding: 1.5rem; }
.wa-two-col { display: grid; grid-template-columns: 1fr 1fr; gap: .85rem; }
@media (max-width: 600px) { .wa-two-col { grid-template-columns: 1fr; } }
.wa-type-tabs {
    display: flex; flex-wrap: wrap; gap: .5rem; margin-bottom: 1rem;
}
.wa-type-tab {
    padding: .5rem .95rem; border-radius: 999px; border: 1.5px solid var(--adm-line);
    background: var(--adm-cream); color: var(--adm-ink); font: 700 .84rem/1 var(--adm-font-head);
    cursor: pointer; transition: all .18s ease;
}
.wa-type-tab.active {
    background: var(--adm-blue); border-color: var(--adm-blue); color: #fff;
}
.wa-phone-frame {
    background: #e5ddd5;
    border: 1px solid rgba(15, 27, 51, .12);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(15, 27, 51, .08);
}
.wa-phone-bar {
    background: #075e54;
    color: #fff;
    padding: .85rem 1.1rem;
    display: flex;
    align-items: center;
    gap: .75rem;
}
.wa-phone-avatar {
    width: 34px; height: 34px; border-radius: 50%;
    background: rgba(255,255,255,.2);
    display: inline-flex; align-items: center; justify-content: center;
    font: 700 .9rem/1 var(--adm-font-head);
}
.wa-chat-canvas {
    padding: 1.25rem;
    min-height: 240px;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    gap: .65rem;
}
.wa-bubble {
    align-self: flex-end;
    max-width: 90%;
    background: #dcf8c6;
    color: #111827;
    padding: .75rem .95rem;
    border-radius: 12px 12px 2px 12px;
    box-shadow: 0 1px 2px rgba(0,0,0,.1);
    font-size: .88rem;
    line-height: 1.55;
    white-space: pre-wrap;
    word-break: break-word;
}
.wa-bubble-media {
    margin-bottom: .5rem;
    padding: .5rem .7rem;
    border-radius: 8px;
    background: rgba(0,0,0,.06);
    font: 600 .78rem/1.3 var(--adm-font-head);
    color: #065f46;
}
.wa-bubble-time {
    text-align: right;
    font-size: .7rem;
    color: #64748b;
    margin-top: .35rem;
}
.dyn-payment-box {
    display: none;
    background: var(--adm-cream);
    border: 1.5px dashed rgba(31, 95, 224, .35);
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1rem;
}
</style>

<div class="page-header">
    <div>
        <h2>Kirim WhatsApp (GoWA)</h2>
        <p style="color:var(--adm-muted);font-size:.88rem;margin-top:.2rem;">
            Kirim pesan teks, gambar, maupun dokumen PDF resmi langsung dari admin melalui server GoWA (<?= htmlspecialchars($waCfg['base_url']) ?>).
        </p>
    </div>
    <div>
        <?php if ($gowaReady): ?>
            <span class="adm-badge adm-badge-green">● GoWA Siap (Basic Auth)</span>
        <?php else: ?>
            <span class="adm-badge adm-badge-amber">▲ GOWA_PASS belum diisi di .env</span>
        <?php endif; ?>
    </div>
</div>

<?php if (!$gowaReady): ?>
<div class="alert alert-error" style="background:#fffbeb;color:#92400e;border-color:#fde68a;">
    <strong>Konfigurasi Diperlukan:</strong> Isi <code>GOWA_PASS=password_basic_auth_anda</code> (dan opsional <code>GOWA_URL</code>, <code>GOWA_USER</code>, <code>GOWA_DEVICE_ID</code>) di file <code>.env</code> agar pesan WhatsApp bisa terkirim ke server GoWA.
</div>
<?php endif; ?>

<?php if ($dbWarning): ?>
<div class="alert alert-error"><?= htmlspecialchars($dbWarning) ?></div>
<?php endif; ?>

<div id="waAlert" class="alert" style="display:none;"></div>

<section class="wa-grid">
    <!-- Composer Form -->
    <div class="adm-panel">
        <div class="adm-panel-head">
            <h3>Tulis Pesan WhatsApp</h3>
            <button type="button" id="btnWaReset" class="btn btn-secondary btn-sm">Reset</button>
        </div>
        <div class="wa-card-body">
            <form id="waComposeForm" enctype="multipart/form-data" onsubmit="return false;">
                <input type="hidden" id="waContactId" value="<?= (int)$prefillContactId ?>">
                <input type="hidden" id="waMsgType" value="text">

                <div class="wa-type-tabs" role="tablist" aria-label="Jenis pesan WhatsApp">
                    <button type="button" class="wa-type-tab active" data-type="text">Pesan Teks</button>
                    <button type="button" class="wa-type-tab" data-type="image">Gambar + Caption</button>
                    <button type="button" class="wa-type-tab" data-type="file">Dokumen PDF</button>
                </div>

                <?php if (!empty($contacts)): ?>
                <div class="form-group">
                    <label for="waQuickContact">Ambil dari Pesan Kontak Masuk (Opsional)</label>
                    <select id="waQuickContact">
                        <option value="">-- Pilih kontak dengan nomor WhatsApp --</option>
                        <?php foreach ($contacts as $c): ?>
                            <option value="<?= htmlspecialchars($c['phone']) ?>"
                                    data-name="<?= htmlspecialchars($c['name']) ?>"
                                    data-id="<?= (int)$c['id'] ?>"
                                    <?= ($prefillContactId > 0 && (int)$c['id'] === $prefillContactId) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name']) ?> (<?= htmlspecialchars($c['phone']) ?>) · <?= ucfirst($c['status'] ?? 'new') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>

                <div class="wa-two-col">
                    <div class="form-group">
                        <label for="waPhone">No. WhatsApp / Group JID * <small style="font-weight:500;color:var(--adm-muted);">(bisa multi dipisah koma)</small></label>
                        <input type="text" id="waPhone" required placeholder="0896..., 62812... atau 120363...@g.us" value="<?= htmlspecialchars($prefillTo) ?>">
                        <small style="color:var(--adm-muted);">Otomatis ubah <code>08...</code> → <code>628...</code>; grup tetap pakai <code>@g.us</code>.</small>
                    </div>
                    <div class="form-group">
                        <label for="waName">Nama Penerima (Opsional)</label>
                        <input type="text" id="waName" placeholder="Bapak/Ibu ..." value="<?= htmlspecialchars($prefillName) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="waTemplate">Template Bisnis (Opsional)</label>
                    <select id="waTemplate">
                        <option value="custom">-- Tulis Manual --</option>
                        <option value="consultation">Tindak Lanjut Konsultasi</option>
                        <option value="payment">Tagihan Pelunasan Proyek</option>
                        <option value="completed">Pemberitahuan Proyek Selesai</option>
                        <option value="update">Laporan Update Progress Proyek</option>
                    </select>
                </div>

                <div id="waPayDyn" class="dyn-payment-box">
                    <div class="wa-two-col">
                        <div class="form-group" style="margin-bottom:0;">
                            <label for="waDynProject">Nama Proyek</label>
                            <input type="text" id="waDynProject" placeholder="Misal: Sistem Kasir & Web">
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label for="waDynAmount">Jumlah Pelunasan (Rp)</label>
                            <input type="text" id="waDynAmount" placeholder="Misal: 1.500.000">
                        </div>
                    </div>
                </div>

                <div id="waMediaBox" style="display:none;background:var(--adm-cream);border:1px solid var(--adm-line);border-radius:12px;padding:1rem;margin-bottom:1rem;">
                    <div class="form-group" id="waImageUrlWrap" style="margin-bottom:.75rem;">
                        <label for="waImageUrl">URL Gambar (jika tidak upload file)</label>
                        <input type="url" id="waImageUrl" placeholder="https://desadroid.com/uploads/...">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label for="waMediaFile" id="waFileLabel">Upload File *</label>
                        <input type="file" id="waMediaFile">
                        <small id="waFileHint" style="color:var(--adm-muted);"></small>
                    </div>
                </div>

                <div class="form-group">
                    <label for="waMessage" id="waMsgLabel">Isi Pesan WhatsApp *</label>
                    <textarea id="waMessage" rows="8" placeholder="Ketik pesan WhatsApp (bisa pakai *tebal* dan _miring_)..."></textarea>
                </div>

                <div style="display:flex;justify-content:flex-end;">
                    <button type="button" id="btnSendWa" class="btn btn-primary">
                        <span>Kirim via GoWA</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Live Chat Bubble Preview -->
    <div class="adm-panel">
        <div class="adm-panel-head">
            <h3>Preview Chat WhatsApp</h3>
            <span class="adm-badge adm-badge-green">GoWA Gateway</span>
        </div>
        <div class="wa-card-body">
            <div class="wa-phone-frame">
                <div class="wa-phone-bar">
                    <span class="wa-phone-avatar" id="prevWaAvatar">D</span>
                    <div>
                        <strong style="display:block;font-size:.92rem;color:#fff;" id="prevWaTarget">Tujuan Belum Diisi</strong>
                        <small style="color:#d1fae5;font-size:.75rem;">Desadroid Consulting · WhatsApp Business</small>
                    </div>
                </div>
                <div class="wa-chat-canvas">
                    <div class="wa-bubble">
                        <div class="wa-bubble-media" id="prevWaMedia" style="display:none;"></div>
                        <div id="prevWaBody">Pratinjau pesan WhatsApp akan muncul di sini saat Anda mengetik...</div>
                        <div class="wa-bubble-time"><?= date('H:i') ?> ✓✓</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- WhatsApp History -->
<section class="adm-panel" style="overflow:hidden;">
    <div class="adm-panel-head">
        <h3>Riwayat Pengiriman WhatsApp</h3>
        <span class="adm-badge adm-badge-muted"><?= count($waHistory) ?> terbaru</span>
    </div>
    <?php if (empty($waHistory)): ?>
        <div class="adm-empty"><p>Belum ada riwayat pengiriman WhatsApp.</p></div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Tujuan</th>
                        <th>Tipe</th>
                        <th>Pesan</th>
                        <th>Provider</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($waHistory as $row): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($row['target']) ?></strong>
                                <?php if (!empty($row['recipient_name'])): ?>
                                    <div style="font-size:.78rem;color:var(--adm-muted);"><?= htmlspecialchars($row['recipient_name']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars(strtoupper($row['message_type'] ?? 'text')) ?></td>
                            <td><?= htmlspecialchars(mb_strimwidth($row['message'] ?? '', 0, 70, '…')) ?></td>
                            <td><?= htmlspecialchars(strtoupper($row['provider'] ?? 'gowa')) ?></td>
                            <td>
                                <?php if ($row['status'] === 'sent'): ?>
                                    <span class="adm-badge adm-badge-green">Terkirim</span>
                                <?php else: ?>
                                    <span class="adm-badge" style="background:#fee2e2;color:#b91c1c;">Gagal</span>
                                    <?php if (!empty($row['error_message'])): ?>
                                        <div style="font-size:.75rem;color:#991b1b;margin-top:.25rem;max-width:240px;line-height:1.35;">
                                            <?= htmlspecialchars(mb_strimwidth((string)$row['error_message'], 0, 110, '…')) ?>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d M Y, H:i', strtotime($row['created_at'])) ?></td>
                            <td>
                                <button type="button"
                                        class="btn btn-secondary btn-sm btn-wa-reuse"
                                        data-phone="<?= htmlspecialchars($row['target']) ?>"
                                        data-name="<?= htmlspecialchars($row['recipient_name'] ?? '') ?>"
                                        data-message="<?= htmlspecialchars($row['message'] ?? '') ?>">
                                    Gunakan Ulang
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeTabs    = document.querySelectorAll('.wa-type-tab');
    const msgTypeInp  = document.getElementById('waMsgType');
    const quickSel    = document.getElementById('waQuickContact');
    const phoneInp    = document.getElementById('waPhone');
    const nameInp     = document.getElementById('waName');
    const contactInp  = document.getElementById('waContactId');
    const tmplSel     = document.getElementById('waTemplate');
    const dynPay      = document.getElementById('waPayDyn');
    const dynProj     = document.getElementById('waDynProject');
    const dynAmount   = document.getElementById('waDynAmount');
    const mediaBox    = document.getElementById('waMediaBox');
    const imgUrlWrap  = document.getElementById('waImageUrlWrap');
    const imgUrlInp   = document.getElementById('waImageUrl');
    const fileInp     = document.getElementById('waMediaFile');
    const fileLabel   = document.getElementById('waFileLabel');
    const fileHint    = document.getElementById('waFileHint');
    const msgLabel    = document.getElementById('waMsgLabel');
    const msgInp      = document.getElementById('waMessage');
    const btnSend     = document.getElementById('btnSendWa');
    const btnReset    = document.getElementById('btnWaReset');
    const alertBox    = document.getElementById('waAlert');

    const prevTarget  = document.getElementById('prevWaTarget');
    const prevAvatar  = document.getElementById('prevWaAvatar');
    const prevMedia   = document.getElementById('prevWaMedia');
    const prevBody    = document.getElementById('prevWaBody');

    function showAlert(type, text) {
        alertBox.className = 'alert ' + (type === 'success' ? 'alert-success' : 'alert-error');
        alertBox.textContent = text;
        alertBox.style.display = 'block';
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function syncTypeUI(type) {
        msgTypeInp.value = type;
        typeTabs.forEach(t => t.classList.toggle('active', t.dataset.type === type));
        if (type === 'text') {
            mediaBox.style.display = 'none';
            msgLabel.textContent = 'Isi Pesan WhatsApp *';
        } else if (type === 'image') {
            mediaBox.style.display = 'block';
            imgUrlWrap.style.display = 'block';
            fileLabel.textContent = 'Upload Gambar (atau isi URL di atas)';
            fileInp.accept = 'image/*';
            fileHint.textContent = 'Format: JPG, PNG, WEBP, GIF (Maks 8MB)';
            msgLabel.textContent = 'Caption Gambar (Opsional)';
        } else {
            mediaBox.style.display = 'block';
            imgUrlWrap.style.display = 'none';
            fileLabel.textContent = 'Upload Dokumen PDF / Office *';
            fileInp.accept = 'application/pdf,.pdf,.doc,.docx,.xls,.xlsx,image/*';
            fileHint.textContent = 'Format: PDF, DOC/DOCX, XLS/XLSX, JPG/PNG (Maks 12MB)';
            msgLabel.textContent = 'Caption Dokumen (Opsional)';
        }
        syncPreview();
    }

    function syncPreview() {
        const phone = phoneInp.value.trim();
        const name  = nameInp.value.trim();
        const type  = msgTypeInp.value;
        prevTarget.textContent = name ? (name + (phone ? ' (' + phone + ')' : '')) : (phone || 'Tujuan Belum Diisi');
        prevAvatar.textContent = ((name || phone || 'D').charAt(0)).toUpperCase();

        if (type === 'image') {
            const fname = fileInp.files[0]?.name || imgUrlInp.value.trim() || 'Belum pilih gambar';
            prevMedia.style.display = 'block';
            prevMedia.textContent = '🖼 Gambar: ' + fname;
        } else if (type === 'file') {
            const fname = fileInp.files[0]?.name || 'Belum pilih dokumen PDF';
            prevMedia.style.display = 'block';
            prevMedia.textContent = '📎 Dokumen: ' + fname;
        } else {
            prevMedia.style.display = 'none';
        }

        prevBody.textContent = msgInp.value.trim() || 'Pratinjau pesan WhatsApp akan muncul di sini saat Anda mengetik...';
    }

    function applyTemplate() {
        const tmpl = tmplSel.value;
        const label = nameInp.value.trim() || 'Bapak/Ibu';

        if (tmpl === 'payment') {
            dynPay.style.display = 'block';
            const pName = dynProj.value.trim() || '[Nama Proyek]';
            const pAmt  = dynAmount.value.trim() || '[Nominal]';
            msgInp.value = `Halo ${label},\n\nKami dari *Desadroid Consulting* menginformasikan bahwa proyek *${pName}* telah selesai dan terdapat rincian pelunasan:\n\n• Nama Proyek: *${pName}*\n• Nominal Tagihan: *Rp ${pAmt}*\n\nMohon konfirmasi atau kirimkan bukti transfer setelah pembayaran dilakukan agar kami dapat segera menyerahkan akses dan aset proyek.\n\nTerima kasih atas kepercayaannya.\n_Tim Keuangan — Desadroid Consulting_`;
        } else {
            dynPay.style.display = 'none';
            if (tmpl === 'consultation') {
                msgInp.value = `Halo ${label},\n\nTerima kasih sudah menghubungi *Desadroid Consulting*!\n\nKami sudah meninjau pesan konsultasi Anda dan siap membantu mendiskusikan kebutuhan website/aplikasi/IoT Anda.\n\nBoleh ceritakan sedikit target fitur utama dan estimasi waktu peluncuran yang diinginkan?\n\nSalam hangat,\n_Tim Desadroid Consulting_`;
            } else if (tmpl === 'completed') {
                msgInp.value = `Halo ${label},\n\nKabar baik! Seluruh tahapan pengembangan proyek Anda bersama *Desadroid Consulting* telah *selesai*.\n\nSilakan lakukan pengecekan menyeluruh terlebih dahulu. Apabila ada penyesuaian minor, silakan langsung kabari kami melalui chat ini.\n\nTerima kasih!\n_Tim Pengembangan — Desadroid_`;
            } else if (tmpl === 'update') {
                msgInp.value = `Halo ${label},\n\nBerikut laporan progress terbaru proyek Anda dari *Desadroid Consulting*:\n\nSaat ini pengerjaan sedang berada di tahap: *[Desain / Coding / Testing]* dan berjalan sesuai jadwal.\n\nJika ada masukan atau pertanyaan, silakan balas pesan ini kapan saja ya.\n\nTerima kasih!`;
            }
        }
        syncPreview();
    }

    typeTabs.forEach(t => t.addEventListener('click', () => syncTypeUI(t.dataset.type)));

    if (quickSel) {
        quickSel.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (this.value) {
                phoneInp.value = this.value;
                nameInp.value = opt.dataset.name || '';
                contactInp.value = opt.dataset.id || '0';
                if (tmplSel.value === 'custom' && !msgInp.value.trim()) {
                    tmplSel.value = 'consultation';
                    applyTemplate();
                } else {
                    syncPreview();
                }
            }
        });
    }

    tmplSel.addEventListener('change', applyTemplate);
    dynProj.addEventListener('input', () => { if (tmplSel.value === 'payment') applyTemplate(); });
    dynAmount.addEventListener('input', () => { if (tmplSel.value === 'payment') applyTemplate(); });
    [phoneInp, nameInp, msgInp, imgUrlInp].forEach(el => el.addEventListener('input', syncPreview));
    fileInp.addEventListener('change', syncPreview);

    btnReset.addEventListener('click', function () {
        phoneInp.value = '';
        nameInp.value = '';
        contactInp.value = '0';
        if (quickSel) quickSel.value = '';
        tmplSel.value = 'custom';
        dynProj.value = '';
        dynAmount.value = '';
        dynPay.style.display = 'none';
        imgUrlInp.value = '';
        fileInp.value = '';
        msgInp.value = '';
        alertBox.style.display = 'none';
        syncTypeUI('text');
    });

    document.querySelectorAll('.btn-wa-reuse').forEach(btn => {
        btn.addEventListener('click', function () {
            phoneInp.value = this.dataset.phone || '';
            nameInp.value = this.dataset.name || '';
            msgInp.value = this.dataset.message || '';
            tmplSel.value = 'custom';
            dynPay.style.display = 'none';
            syncTypeUI('text');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });

    btnSend.addEventListener('click', async function () {
        const phone = phoneInp.value.trim();
        const type  = msgTypeInp.value;
        const msg   = msgInp.value.trim();
        if (!phone) { showAlert('error', 'Nomor WhatsApp / Group JID wajib diisi.'); return; }
        if (type === 'text' && !msg) { showAlert('error', 'Isi pesan WhatsApp wajib diisi.'); return; }

        const fd = new FormData();
        fd.append('phone', phone);
        fd.append('recipient_name', nameInp.value.trim());
        fd.append('message_type', type);
        fd.append('message', msg);
        fd.append('image_url', imgUrlInp.value.trim());
        fd.append('contact_id', contactInp.value || '0');
        if (fileInp.files[0]) {
            fd.append('media_file', fileInp.files[0]);
        }

        const origHtml = btnSend.innerHTML;
        const origBg   = btnSend.style.background;
        btnSend.disabled = true;
        btnSend.textContent = 'Mengirim...';

        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const res = await fetch('./send.php', {
                method: 'POST',
                headers: { 'X-CSRF-Token': csrf },
                body: fd
            });
            const data = await res.json();
            if (data.success) {
                btnSend.textContent = '✓ Terkirim!';
                btnSend.style.background = '#16a34a';
                showAlert('success', data.message || 'Pesan WhatsApp terkirim!');
                setTimeout(() => window.location.reload(), 1300);
            } else {
                btnSend.textContent = 'Gagal';
                btnSend.style.background = '#dc2626';
                showAlert('error', data.error || 'Gagal mengirim pesan WhatsApp.');
                setTimeout(() => {
                    btnSend.innerHTML = origHtml;
                    btnSend.style.background = origBg;
                    btnSend.disabled = false;
                }, 1700);
            }
        } catch (err) {
            showAlert('error', 'Kesalahan jaringan saat menghubungi server.');
            btnSend.innerHTML = origHtml;
            btnSend.style.background = origBg;
            btnSend.disabled = false;
        }
    });

    if (<?= ($prefillTo !== '' && $prefillContactId > 0) ? 'true' : 'false' ?>) {
        tmplSel.value = 'consultation';
        applyTemplate();
    } else {
        syncPreview();
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>
