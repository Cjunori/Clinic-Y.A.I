<?php

declare(strict_types=1);

use common\models\Reservasi;
use dokterBackend\models\PemeriksaanForm;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var PemeriksaanForm $model */
/** @var Reservasi $reservasi */

$form = ActiveForm::begin();
?>
<div class="row g-3">
    <div class="col-md-6">
        <?= $form->field($model, 'tekanan_darah')->textInput(['placeholder' => '120/80 mmHg']) ?>
    </div>
    <div class="col-md-6">
        <?= $form->field($model, 'suhu_tubuh')->textInput(['placeholder' => '36.6 C']) ?>
    </div>
    <div class="col-12">
        <?= $form->field($model, 'diagnosis')->textInput([
            'placeholder' => 'Contoh: Infeksi saluran napas atas ringan',
            'autofocus' => true,
        ]) ?>
    </div>
    <div class="col-12">
        <?= $form->field($model, 'tindakan')->textInput([
            'placeholder' => 'Contoh: Pemeriksaan fisik & edukasi terapi',
        ]) ?>
    </div>
    <div class="col-12">
        <?= $form->field($model, 'resep')->textInput([
            'placeholder' => 'Contoh: Paracetamol 500mg 3x1',
        ]) ?>
    </div>
    <div class="col-12">
        <?= $form->field($model, 'catatan')->textarea(['rows' => 3]) ?>
    </div>
</div>

<div class="form-group mt-3 d-flex gap-2">
    <?= Html::submitButton('Simpan &amp; Selesaikan Antrean', ['class' => 'btn btn-success']) ?>
    <?= Html::a('Tutup', ['index2', 'tanggal' => $reservasi->jadwal->tanggal], ['class' => 'btn btn-outline-secondary']) ?>
</div>
<?php ActiveForm::end(); ?>
