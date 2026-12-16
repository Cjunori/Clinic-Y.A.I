<?php

namespace adminfrontend\assets;

use yii\web\AssetBundle;

/**
 * Main adminfrontend application asset bundle.
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/site.css',
        'css/customadmfrontend.css',
    ];
    public $js = [
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset',
        'common\assets\ColorModeAsset',
    ];
}