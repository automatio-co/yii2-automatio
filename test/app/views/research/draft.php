<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $title */
/** @var string $html */
$this->title = $title;
?>
<h1><?= Html::encode($title) ?></h1>
<?= $html ?>
