<?php

declare(strict_types=1);

namespace automatio\yii2;

use yii\web\AssetBundle;

class PanelAsset extends AssetBundle
{
    public $sourcePath = __DIR__ . '/assets';

    public $css = ['desk.css'];

    public $js = ['desk.js'];
}
