<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $themes string[] */
/* @var $subthemes string[] */
/* @var $selectedTheme string */
/* @var $selectedSubtheme string */
/* @var $content string */

$this->title = 'База Знаний';
$ajaxUrl = Url::to(['site/index']);

?>

<div class="knowledge-base-wrapper">
    <h1 class="page-title"><?= Html::encode($this->title) ?></h1>

    <div class="container">
        <div class="block" id="themes-block">
            <h3>Тема</h3>
            <?php foreach ($themes as $theme): ?>
                <div class="item <?= $theme === $selectedTheme ? 'selected' : '' ?>">
                    <?= Html::a(Html::encode($theme), ['site/index', 'theme' => $theme], [
                        'class' => 'theme-link',
                        'data-theme' => $theme,
                        'tabindex' => '-1',
                    ]) ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="block" id="subthemes-block">
            <h3>Подтема</h3>
            <?php foreach ($subthemes as $subtheme): ?>
                <div class="item <?= $subtheme === $selectedSubtheme ? 'selected' : '' ?>">
                    <?= Html::a(Html::encode($subtheme), ['site/index', 'theme' => $selectedTheme, 'subtheme' => $subtheme], [
                        'class' => 'subtheme-link',
                        'data-subtheme' => $subtheme,
                        'tabindex' => '-1',
                    ]) ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="block content-block" id="content-block">
            <h3>Содержимое</h3>
            <div id="content-area"><?= Html::encode($content) ?></div>
        </div>
    </div>
</div>

<?php
$js = <<<JS
// Обработчик клика по теме
$('#themes-block').on('click', '.theme-link', function(e) {
    e.preventDefault();
    var theme = $(this).data('theme');

    $.ajax({
        url: '$ajaxUrl',
        data: {theme: theme},
        success: function(response) {
            $('#subthemes-block').html('<h3>Подтема</h3>' + response.subthemesHtml);
            $('#content-area').text(response.content);
            $('#themes-block .item').removeClass('selected');
            $('#themes-block .item:has(a[data-theme="' + theme + '"])').addClass('selected');
        }
    });
});

// Обработчик клика по подтеме
$('#subthemes-block').on('click', '.subtheme-link', function(e) {
    e.preventDefault();
    var theme = $('#themes-block .item.selected a').data('theme');
    var subtheme = $(this).data('subtheme');

    $.ajax({
        url: '$ajaxUrl',
        data: {theme: theme, subtheme: subtheme},
        success: function(response) {
            $('#subthemes-block').html('<h3>Подтема</h3>' + response.subthemesHtml);
            $('#content-area').text(response.content);
        }
    });
});
JS;

$this->registerJs($js);
?>
