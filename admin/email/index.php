<?php
$page_title = 'Kirim Email';
require_once '../../config/db.php';
require_once '../includes/header.php';
require_once '../../config/mail.php';

$mailCfg = getMailConfig();
$smtpReady = $mailCfg['password'] !== '';

$prefillTo        = trim($_GET['to'] ?? '');
$prefillName      = trim($_GET['name'] ?? '');
$prefillSubject   = trim($_GET['subject'] ?? '');
$prefillContactId = isset($_GET['contact_id']) ? intval($_GET['contact_id']) : 0;

$contacts = [];
$sentHistory = [];
$dbWarning = '';

if ($pdo) {
    try {
        ensureSentEmailsTable($pdo);
        $contacts = $pdo->query("
            SELECT id, name, email, status, created_at
            FROM contact_messages
            ORDER BY created_at DESC
            LIMIT 30
        ")->fetchAll();

        $sentHistory = $pdo->query("
            SELECT s.*, u.full_name AS sender_name
            FROM sent_emails s
            LEFT JOIN admin_users u ON s.sent_by = u.id
            ORDER BY s.created_at DESC
            LIMIT 15
        ")->fetchAll();
    } catch (Exception $e) {
        $dbWarning = 'Riwayat database belum dapat dimuat: ' . $e->getMessage();
    }
}
?>

<style>
.email-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
    gap: 1.5rem;
    align-items: start;
    margin-bottom: 1.75rem;
}
@media (max-width: 1024px) {
    .email-grid { grid-template-columns: 1fr; }
}
.email-card-body { padding: 1.5rem; }
.smtp-pill {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    padding: .42rem .85rem;
    border-radius: 999px;
    font: 700 .78rem/1 var(--adm-font-head);
}
.smtp-pill.ok { background: #e4f7ec; color: #14532d; border: 1px solid #b6e6c8; }
.smtp-pill.warn { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
.dyn-payment-box {
    display: none;
    background: var(--adm-cream);
    border: 1.5px dashed rgba(31, 95, 224, .35);
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1rem;
}
.dyn-payment-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: .85rem;
}
@media (max-width: 600px) {
    .dyn-payment-grid { grid-template-columns: 1fr; }
}
.preview-shell {
    background: #f8fafc;
    border: 1px solid var(--adm-line);
    border-radius: 14px;
    padding: 1.25rem;
}
.preview-card {
    max-width: 560px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(15, 23, 42, .08);
    border: 1px solid #e2e8f0;
}
.preview-card-head {
    background: linear-gradient(135deg, #0b1a3a 0%, #0f172a 100%);
    padding: 1.35rem 1.5rem;
    text-align: center;
}
.preview-card-head h4 {
    color: #ffffff;
    margin: 0;
    font-size: 1.2rem;
    font-weight: 700;
}
.preview-card-head h4 span { color: #3b82f6; }
.preview-card-head p {
    color: #94a3b8;
    margin: .3rem 0 0;
    font-size: .7rem;
    letter-spacing: .08em;
    text-transform: uppercase;
}
.preview-meta-bar {
    padding: .75rem 1.35rem;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    font-size: .8rem;
    color: #475569;
    display: flex;
    flex-direction: column;
    gap: .2rem;
}
.preview-card-body {
    padding: 1.5rem 1.6rem;
    color: #334155;
    font-size: .88rem;
    line-height: 1.75;
    min-height: 180px;
    white-space: pre-wrap;
    word-break: break-word;
}
.preview-card-foot {
    background: #f1f5f9;
    padding: 1.1rem 1.4rem;
    text-align: center;
    color: #64748b;
    font-size: .76rem;
    border-top: 1px solid #e2e8f0;
}
.preview-card-foot a { color: #1f5fe0; font-weight: 600; }
.email-status-toast {
    display: none;
    margin-bottom: 1rem;
}
</style>

<div class="page-header">
    <div>
        <h2>Kirim Email Resmi</h2>
        <p style="color:var(--adm-muted);font-size:.88rem;margin-top:.2rem;">
            Kirim email ber-template Desadroid Consulting langsung dari panel admin via SMTP (<?= htmlspecialchars($mailCfg['from_email']) ?>).
        </p>
    </div>
    <div>
        <?php if ($smtpReady): ?>
            <span class="smtp-pill ok">● SMTP Siap (<?= htmlspecialchars($mailCfg['host']) ?>)</span>
        <?php else: ?>
            <span class="smtp-pill warn">▲ SMTP_PASS belum diisi di .env</span>
        <?php endif; ?>
    </div>
</div>

<?php if (!$smtpReady): ?>
<div class="alert alert-error" style="background:#fffbeb;color:#92400e;border-color:#fde68a;">
    <strong>Konfigurasi Diperlukan:</strong> Tambahkan <code>SMTP_PASS=password_email_anda</code> (dan opsional <code>SMTP_HOST</code>, <code>SMTP_USER</code>, <code>SMTP_PORT</code>) ke file <code>.env</code> di luar <code>public_html</code> (<code>/home/desq9421/apikey/.env</code>) atau di root proyek agar email bisa terkirim.
</div>
<?php endif; ?>

<?php if ($dbWarning): ?>
<div class="alert alert-error"><?= htmlspecialchars($dbWarning) ?></div>
<?php endif; ?>

<div id="emailAlert" class="alert email-status-toast"></div>

<section class="email-grid">
    <!-- Composer Form -->
    <div class="adm-panel">
        <div class="adm-panel-head">
            <h3>Tulis Email</h3>
            <button type="button" id="btnResetForm" class="btn btn-secondary btn-sm">Reset</button>
        </div>
        <div class="email-card-body">
            <form id="composeEmailForm" onsubmit="return false;">
                <input type="hidden" id="contactId" value="<?= (int)$prefillContactId ?>">

                <?php if (!empty($contacts)): ?>
                <div class="form-group">
                    <label for="quickRecipient">Ambil Penerima dari Pesan Masuk (Opsional)</label>
                    <select id="quickRecipient">
                        <option value="">-- Pilih pengirim pesan kontak --</option>
                        <?php foreach ($contacts as $c): ?>
                            <option value="<?= htmlspecialchars($c['email']) ?>"
                                    data-name="<?= htmlspecialchars($c['name']) ?>"
                                    data-id="<?= (int)$c['id'] ?>"
                                    <?= ($prefillContactId > 0 && (int)$c['id'] === $prefillContactId) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name']) ?> (<?= htmlspecialchars($c['email']) ?>) · <?= ucfirst($c['status'] ?? 'new') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>

                <div class="dyn-payment-grid">
                    <div class="form-group">
                        <label for="emailAddress">Email Tujuan *</label>
                        <input type="email" id="emailAddress" required placeholder="klien@perusahaan.com" value="<?= htmlspecialchars($prefillTo) ?>">
                    </div>
                    <div class="form-group">
                        <label for="recipientName">Nama Penerima (Opsional)</label>
                        <input type="text" id="recipientName" placeholder="Bapak/Ibu ..." value="<?= htmlspecialchars($prefillName) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="emailTemplate">Template Pesan</label>
                    <select id="emailTemplate">
                        <option value="custom">-- Tulis Manual / Tanpa Template --</option>
                        <option value="consultation">Tindak Lanjut Konsultasi (Balas Pesan)</option>
                        <option value="payment">Tagihan Pelunasan Proyek</option>
                        <option value="completed">Proyek Selesai</option>
                        <option value="update">Update Progress Proyek</option>
                    </select>
                </div>

                <div id="paymentDynamicForm" class="dyn-payment-box">
                    <div class="dyn-payment-grid">
                        <div class="form-group" style="margin-bottom:0;">
                            <label for="dynProjectName">Nama Proyek</label>
                            <input type="text" id="dynProjectName" placeholder="Misal: Aplikasi Kasir">
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label for="dynAmount">Jumlah Pelunasan (Rp)</label>
                            <input type="text" id="dynAmount" placeholder="Misal: 1.500.000">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="emailSubject">Subjek *</label>
                    <input type="text" id="emailSubject" required placeholder="Subjek email..." value="<?= htmlspecialchars($prefillSubject) ?>">
                </div>

                <div class="form-group">
                    <label for="emailMessage">Isi Pesan *</label>
                    <textarea id="emailMessage" rows="9" required placeholder="Ketik pesan Anda di sini..."></textarea>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:.75rem;margin-top:.5rem;">
                    <button type="button" id="btnKirimEmail" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        <span>Kirim Email</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Live HTML Email Preview -->
    <div class="adm-panel">
        <div class="adm-panel-head">
            <h3>Preview Tampilan Email</h3>
            <span class="adm-badge adm-badge-blue">HTML Template</span>
        </div>
        <div class="email-card-body">
            <div class="preview-shell">
                <div class="preview-card">
                    <div class="preview-card-head">
                        <h1>Desadroid <span>Consulting</span></h1>
                        <p>IT Consultant · Software &amp; IoT Solutions</p>
                    </div>
                    <div class="preview-meta-bar">
                        <div><strong>Kepada:</strong> <span id="prevTo"><?= $prefillTo !== '' ? htmlspecialchars($prefillTo) : 'klien@perusahaan.com' ?></span></div>
                        <div><strong>Subjek:</strong> <span id="prevSubject"><?= $prefillSubject !== '' ? htmlspecialchars($prefillSubject) : '(Belum ada subjek)' ?></span></div>
                    </div>
                    <div class="preview-card-body" id="prevBody">Pratinjau isi email akan muncul di sini saat Anda mengetik atau memilih template...</div>
                    <div class="preview-card-foot">
                        <strong>Desadroid Consulting</strong><br>
                        <a href="<?= htmlspecialchars($mailCfg['site_url']) ?>" target="_blank" rel="noopener"><?= htmlspecialchars(preg_replace('#^https?://#i', '', $mailCfg['site_url'])) ?></a><br><br>
                        &copy; <?= date('Y') ?> Desadroid Consulting. Semua Hak Dilindungi.<br>
                        <div style="font-size:.68rem;color:#94a3b8;margin-top:.55rem;">Ref: <?= date('YmdHis') ?>-XXXX</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sent Email History -->
<section class="adm-panel" style="overflow:hidden;">
    <div class="adm-panel-head">
        <h3>Riwayat Email Terkirim</h3>
        <span class="adm-badge adm-badge-muted"><?= count($sentHistory) ?> terbaru</span>
    </div>
    <?php if (empty($sentHistory)): ?>
        <div class="adm-empty">
            <p>Belum ada riwayat email yang tercatat.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Penerima</th>
                        <th>Subjek</th>
                        <th>Status</th>
                        <th>Pengirim</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sentHistory as $row): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($row['recipient_email']) ?></strong>
                                <?php if (!empty($row['recipient_name'])): ?>
                                    <div style="font-size:.78rem;color:#64748b;"><?= htmlspecialchars($row['recipient_name']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= htmlspecialchars(mb_strimwidth($row['subject'], 0, 52, '…')) ?>
                                <?php if (!empty($row['ref_id'])): ?>
                                    <div style="font-size:.74rem;color:#94a3b8;">Ref: <?= htmlspecialchars($row['ref_id']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['status'] === 'sent'): ?>
                                    <span class="adm-badge adm-badge-green">Terkirim</span>
                                <?php else: ?>
                                    <span class="adm-badge" style="background:#fee2e2;color:#b91c1c;" title="<?= htmlspecialchars($row['error_message'] ?? '') ?>">Gagal</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['sender_name'] ?? '-') ?></td>
                            <td><?= date('d M Y, H:i', strtotime($row['created_at'])) ?></td>
                            <td>
                                <button type="button"
                                        class="btn btn-secondary btn-sm btn-reuse"
                                        data-email="<?= htmlspecialchars($row['recipient_email']) ?>"
                                        data-name="<?= htmlspecialchars($row['recipient_name'] ?? '') ?>"
                                        data-subject="<?= htmlspecialchars($row['subject']) ?>"
                                        data-message="<?= htmlspecialchars($row['message']) ?>">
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
    const quickRecipient = document.getElementById('quickRecipient');
    const emailInput     = document.getElementById('emailAddress');
    const nameInput      = document.getElementById('recipientName');
    const contactIdInput = document.getElementById('contactId');
    const tmplSelect     = document.getElementById('emailTemplate');
    const dynForm        = document.getElementById('paymentDynamicForm');
    const dynProject     = document.getElementById('dynProjectName');
    const dynAmount      = document.getElementById('dynAmount');
    const subjectInput   = document.getElementById('emailSubject');
    const messageInput   = document.getElementById('emailMessage');
    const btnSend        = document.getElementById('btnKirimEmail');
    const btnReset       = document.getElementById('btnResetForm');
    const alertBox       = document.getElementById('emailAlert');

    const prevTo         = document.getElementById('prevTo');
    const prevSubject    = document.getElementById('prevSubject');
    const prevBody       = document.getElementById('prevBody');

    function syncPreview() {
        const to   = emailInput.value.trim();
        const name = nameInput.value.trim();
        prevTo.textContent = name ? (name + ' <' + (to || 'klien@perusahaan.com') + '>') : (to || 'klien@perusahaan.com');
        prevSubject.textContent = subjectInput.value.trim() || '(Belum ada subjek)';
        prevBody.textContent = messageInput.value.trim() || 'Pratinjau isi email akan muncul di sini saat Anda mengetik atau memilih template...';
    }

    function showAlert(type, text) {
        alertBox.className = 'alert email-status-toast ' + (type === 'success' ? 'alert-success' : 'alert-error');
        alertBox.textContent = text;
        alertBox.style.display = 'block';
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function applyTemplate() {
        const tmpl = tmplSelect.value;
        const recipientLabel = nameInput.value.trim() || 'Bapak/Ibu';

        if (tmpl === 'payment') {
            dynForm.style.display = 'block';
            const pName = dynProject.value.trim() || '[Nama Proyek]';
            const pAmount = dynAmount.value.trim() || '[Nominal]';
            subjectInput.value = 'Menunggu Pembayaran: Pelunasan Proyek ' + (pName !== '[Nama Proyek]' ? pName : '');
            messageInput.value = `Yth. ${recipientLabel},\n\nSemoga Anda dalam keadaan baik dan sehat.\n\nMelalui email ini, kami dari Tim Desadroid Consulting bermaksud menginformasikan bahwa proyek Anda telah selesai dikerjakan, dan terdapat tagihan pelunasan yang perlu segera diselesaikan.\n\nRincian Tagihan:\n- Nama Proyek: ${pName}\n- Keterangan: Pelunasan Proyek\n- Jumlah Tagihan: Rp ${pAmount}\n\nMohon untuk segera melakukan pembayaran ke rekening resmi kami agar kami dapat segera menyerahkan seluruh aset dan source code proyek kepada Anda. Jika Anda telah melakukan pembayaran, mohon abaikan email ini atau kirimkan bukti transfer kepada kami.\n\nTerima kasih atas kerja sama dan kepercayaan Anda menggunakan layanan Desadroid Consulting.\n\nHormat kami,\nTim Keuangan - Desadroid Consulting`;
        } else {
            dynForm.style.display = 'none';
            if (tmpl === 'completed') {
                subjectInput.value = 'Pemberitahuan Resmi: Proyek Anda Telah Selesai [Action Required]';
                messageInput.value = `Yth. ${recipientLabel},\n\nSalam hangat dari Desadroid Consulting.\n\nDengan senang hati kami informasikan bahwa seluruh tahapan pengembangan untuk proyek Anda telah berhasil kami selesaikan dengan baik.\n\nTim kami telah memastikan semua fitur dan spesifikasi sesuai dengan kesepakatan awal serta standar kualitas kami.\n\nLangkah Selanjutnya:\n1. Silakan lakukan pengecekan menyeluruh (User Acceptance Test) pada sistem/aplikasi Anda.\n2. Apabila ada penyesuaian minor sesuai garansi, mohon segera sampaikan kepada kami.\n\nTerima kasih telah mempercayakan proyek Anda bersama Desadroid Consulting.\n\nHormat kami,\nTim Pengembangan - Desadroid Consulting`;
            } else if (tmpl === 'update') {
                subjectInput.value = 'Laporan Pembaruan Progress Proyek Desadroid Anda';
                messageInput.value = `Yth. ${recipientLabel},\n\nSemoga hari Anda menyenangkan.\n\nKami dari Tim Desadroid Consulting ingin memberikan laporan berkala mengenai perkembangan (progress) proyek Anda yang saat ini sedang kami kerjakan.\n\nSaat ini tim kami sedang berada di tahap: [Tulis Tahapan Proyek, misal: Desain / Coding / Testing].\nSejauh ini pengerjaan berjalan lancar dan sesuai dengan linimasa (timeline) yang telah disepakati.\n\nJika Anda memiliki pertanyaan atau masukan terkait perkembangan ini, jangan ragu untuk membalas email ini atau menghubungi kami via WhatsApp.\n\nTerima kasih,\nTim Manajerial - Desadroid Consulting`;
            } else if (tmpl === 'consultation') {
                subjectInput.value = 'Tindak Lanjut Konsultasi IT — Desadroid Consulting';
                messageInput.value = `Yth. ${recipientLabel},\n\nTerima kasih telah menghubungi Desadroid Consulting.\n\nKami telah menerima pesan konsultasi Anda dan siap membantu mendiskusikan kebutuhan sistem/aplikasi Anda secara lebih mendalam.\n\nAgar diskusi lebih efektif, bolehkah kami menjadwalkan sesi diskusi singkat atau menerima detail singkat terkait:\n1. Target fitur utama yang diinginkan\n2. Estimasi waktu implementasi yang diharapkan\n\nSilakan balas email ini dengan waktu luang Anda.\n\nSalam hangat,\nTim Desadroid Consulting`;
            }
        }
        syncPreview();
    }

    if (quickRecipient) {
        quickRecipient.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (this.value) {
                emailInput.value = this.value;
                nameInput.value = opt.dataset.name || '';
                contactIdInput.value = opt.dataset.id || '0';
                if (tmplSelect.value === 'custom' && !messageInput.value.trim()) {
                    tmplSelect.value = 'consultation';
                    applyTemplate();
                } else {
                    syncPreview();
                }
            }
        });
    }

    tmplSelect.addEventListener('change', applyTemplate);
    dynProject.addEventListener('input', function () { if (tmplSelect.value === 'payment') applyTemplate(); });
    dynAmount.addEventListener('input', function () { if (tmplSelect.value === 'payment') applyTemplate(); });
    emailInput.addEventListener('input', syncPreview);
    nameInput.addEventListener('input', syncPreview);
    subjectInput.addEventListener('input', syncPreview);
    messageInput.addEventListener('input', syncPreview);

    btnReset.addEventListener('click', function () {
        emailInput.value = '';
        nameInput.value = '';
        contactIdInput.value = '0';
        if (quickRecipient) quickRecipient.value = '';
        tmplSelect.value = 'custom';
        dynProject.value = '';
        dynAmount.value = '';
        dynForm.style.display = 'none';
        subjectInput.value = '';
        messageInput.value = '';
        alertBox.style.display = 'none';
        syncPreview();
    });

    document.querySelectorAll('.btn-reuse').forEach(function (btn) {
        btn.addEventListener('click', function () {
            emailInput.value = this.dataset.email || '';
            nameInput.value = this.dataset.name || '';
            subjectInput.value = this.dataset.subject || '';
            messageInput.value = this.dataset.message || '';
            tmplSelect.value = 'custom';
            dynForm.style.display = 'none';
            syncPreview();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });

    btnSend.addEventListener('click', async function () {
        const email   = emailInput.value.trim();
        const name    = nameInput.value.trim();
        const subject = subjectInput.value.trim();
        const message = messageInput.value.trim();

        if (!email || !subject || !message) {
            showAlert('error', 'Harap isi Email Tujuan, Subjek, dan Isi Pesan terlebih dahulu.');
            return;
        }

        const origHtml = btnSend.innerHTML;
        const origBg   = btnSend.style.background;
        btnSend.disabled = true;
        btnSend.style.opacity = '0.8';
        btnSend.innerHTML = '<span>Mengirim...</span>';

        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const res = await fetch('./send.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrf
                },
                body: JSON.stringify({
                    email: email,
                    recipient_name: name,
                    subject: subject,
                    message: message,
                    template: tmplSelect.value,
                    contact_id: parseInt(contactIdInput.value || '0', 10)
                })
            });
            const data = await res.json();

            if (data.success) {
                btnSend.innerHTML = '<span>✓ Terkirim!</span>';
                btnSend.style.background = '#16a34a';
                showAlert('success', (data.message || 'Email berhasil dikirim!') + (data.ref_id ? ' (Ref: ' + data.ref_id + ')' : ''));
                setTimeout(() => { window.location.reload(); }, 1300);
            } else {
                btnSend.innerHTML = '<span>Gagal</span>';
                btnSend.style.background = '#dc2626';
                showAlert('error', data.error || 'Gagal mengirim email.');
                setTimeout(() => {
                    btnSend.innerHTML = origHtml;
                    btnSend.style.background = origBg;
                    btnSend.disabled = false;
                    btnSend.style.opacity = '1';
                }, 1800);
            }
        } catch (err) {
            btnSend.innerHTML = '<span>Error</span>';
            btnSend.style.background = '#dc2626';
            showAlert('error', 'Terjadi kesalahan jaringan saat menghubungi server.');
            setTimeout(() => {
                btnSend.innerHTML = origHtml;
                btnSend.style.background = origBg;
                btnSend.disabled = false;
                btnSend.style.opacity = '1';
            }, 1800);
        }
    });

    if (prefillShouldTemplate()) {
        tmplSelect.value = 'consultation';
        applyTemplate();
    } else {
        syncPreview();
    }

    function prefillShouldTemplate() {
        return <?= ($prefillTo !== '' && $prefillSubject === '' && $prefillContactId > 0) ? 'true' : 'false' ?>;
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>
