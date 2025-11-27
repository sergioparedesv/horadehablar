<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Registro';
?>

<h1>Registro</h1>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($model, 'nombre') ?>
<?= $form->field($model, 'email') ?>
<?= $form->field($model, 'telefono') ?>
<?= $form->field($model, 'password')->passwordInput() ?>

<div class="form-group">
    <?= Html::submitButton('Registrarse', ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>
