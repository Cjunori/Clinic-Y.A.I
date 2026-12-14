<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var PasienBackend\models\TiketCsForm $model */
/** @var common\models\Pasien|null $PasienBackend */
/** @var common\models\TiketCs[] $tickets */
/** @var array<int, array{q:string,a:string}> $faqs */

use common\models\TiketCs;
use PasienBackend\models\TiketCsForm;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Customer Service';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="customer-service-index">
    <div class="card mb-4">
        <div class="card-body p-4">
            <div class="small text-primary fw-semibold mb-1">Layanan Pelanggan Y.A.I KLINIK</div>
            <h1 class="h3 fw-bold mb-2">Pusat Bantuan &amp; Informasi Pasien</h1>
            <p class="text-body-secondary mb-3">
                Tim Customer Service dan Petugas Pendaftaran kami siap membantu kendala reservasi,
                informasi paket Medical Check-Up, ketersediaan vaksin, maupun masukan layanan.
            </p>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="bg-body-tertiary rounded-3 p-3 border">
                        <div class="small text-body-secondary">Telepon &amp; WhatsApp Klinik</div>
                        <div class="fw-bold">(021) 391-4820 / 0812-9000-4820</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bg-body-tertiary rounded-3 p-3 border">
                        <div class="small text-body-secondary">Email Resmi</div>
                        <div class="fw-bold">cs@yaiklinik.id</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bg-body-tertiary rounded-3 p-3 border">
                        <div class="small text-body-secondary">Alamat Klinik</div>
                        <div class="fw-bold">Jl. Salemba Raya No. 7A, Jakarta Pusat</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- FAQ Accordion -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header fw-bold">Pertanyaan yang Sering Diajukan (FAQ)</div>
                <div class="card-body">
                    <div class="accordion" id="faqAccordion">
                        <?php foreach ($faqs as $idx => $faq): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faqHeading<?= $idx ?>">
                                    <button
                                        class="accordion-button <?= $idx !== 0 ? 'collapsed' : '' ?>"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#faqCollapse<?= $idx ?>"
                                        aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>"
                                        aria-controls="faqCollapse<?= $idx ?>"
                                    >
                                        <?= Html::encode($faq['q']) ?>
                                    </button>
                                </h2>
                                <div
                                    id="faqCollapse<?= $idx ?>"
                                    class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>"
                                    aria-labelledby="faqHeading<?= $idx ?>"
                                    data-bs-parent="#faqAccordion"
                                >
                                    <div class="accordion-body small text-body-secondary">
                                        <?= Html::encode($faq['a']) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Kirim Tiket CS -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header fw-bold">Kirim Pesan ke Customer Service</div>
                <div class="card-body">
                    <?php if (Yii::$app->user->isGuest): ?>
                        <div class="alert alert-info mb-3">
                            Silakan masuk atau daftar akun PasienBackend untuk mengirim tiket bantuan langsung ke Admin Klinik dan memantau balasannya.
                        </div>
                        <?= Html::a('Masuk / Daftar Pasien', ['/site/login'], ['class' => 'btn btn-primary']) ?>
                    <?php elseif ($PasienBackend === null): ?>
                        <div class="alert alert-warning mb-3">
                            Lengkapi profil PasienBackend (NIK) Anda terlebih dahulu sebelum membuat tiket Customer Service.
                        </div>
                        <?= Html::a('Lengkapi Profil Pasien', ['/portal/profil'], ['class' => 'btn btn-primary']) ?>
                    <?php else: ?>
                        <p class="small text-body-secondary">
                            Tiket bantuan Anda langsung tercatat di sistem Admin Klinik untuk ditindaklanjuti.
                        </p>
                        <?php $form = ActiveForm::begin(); ?>

                        <?= $form->field($model, 'kategori')->dropDownList(TiketCsForm::kategoriOptions()) ?>

                        <?= $form->field($model, 'subjek')->textInput([
                            'maxlength' => true,
                            'placeholder' => 'Ringkasan pertanyaan atau kendala Anda',
                        ]) ?>

                        <?= $form->field($model, 'pesan')->textarea([
                            'rows' => 4,
                            'placeholder' => 'Tuliskan pertanyaan atau kendala Anda secara detail...',
                        ]) ?>

                        <div class="form-group mt-3">
                            <?= Html::submitButton('Kirim Pesan Bantuan', ['class' => 'btn btn-primary']) ?>
                        </div>

                        <?php ActiveForm::end(); ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Tiket CS Pasien -->
    <?php if (!Yii::$app->user->isGuest && $PasienBackend !== null): ?>
        <h2 class="h5 fw-bold mb-3">Riwayat Tiket Customer Service Saya</h2>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Kategori</th>
                        <th>Subjek</th>
                        <th>Status</th>
                        <th>Tanggal Masuk</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($tickets === []): ?>
                        <tr>
                            <td colspan="6" class="text-center text-body-secondary py-4">
                                Anda belum pernah mengirim tiket Customer Service.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($tickets as $ticket): ?>
                            <tr>
                                <td><code><?= Html::encode($ticket->kode_tiket) ?></code></td>
                                <td><?= Html::encode($ticket->kategori) ?></td>
                                <td><?= Html::encode($ticket->subjek ?: '-') ?></td>
                                <td>
                                    <span class="badge <?= $ticket->getBadgeClass() ?>">
                                        <?= Html::encode(TiketCs::statusList()[$ticket->status] ?? $ticket->status) ?>
                                    </span>
                                </td>
                                <td><?= Html::encode(Yii::$app->formatter->asDatetime($ticket->dibuat_pada, 'php:d M Y, H:i')) ?></td>
                                <td class="text-end">
                                    <?= Html::a(
                                        '<i class="fa fa-eye"></i> Lihat Percakapan',
                                        ['view', 'id' => $ticket->id_tiket],
                                        ['class' => 'btn btn-info btn-sm text-white'],
                                    ) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
