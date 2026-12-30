<?php

use automatio\yii2\ResearchPanel;

/** @var yii\web\View $this */
$this->title = 'Research';
?>
<h1>Research</h1>
<?= ResearchPanel::widget(['url' => ['research/desk'], 'draft' => true]) ?>
