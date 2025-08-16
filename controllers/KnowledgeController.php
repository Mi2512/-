<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\KnowledgeBase;

class KnowledgeController extends Controller
{
    /**
     * Главная страница 
     * @return string|Response 
     */
    public function actionIndex()
    {
        $kb = new KnowledgeBase();

        $themes = $kb->getThemes();
        $selectedTheme = Yii::$app->request->get('theme', $this->getDefaultTheme($themes));

        $subthemes = $kb->getSubthemes($selectedTheme);
        $selectedSubtheme = Yii::$app->request->get('subtheme', $this->getDefaultSubtheme($subthemes));

        $content = $kb->getContent($selectedTheme, $selectedSubtheme);

        if (Yii::$app->request->isAjax) {
            return $this->asJson([
                'subthemesHtml' => $this->renderSubthemesHtml($subthemes, $selectedSubtheme, $selectedTheme),
                'content' => $content,
            ]);
        }

        return $this->render('index', [
            'themes' => $themes,
            'subthemes' => $subthemes,
            'selectedTheme' => $selectedTheme,
            'selectedSubtheme' => $selectedSubtheme,
            'content' => $content,
        ]);
    }

    /**
     * Получить дефолтную тему первую из списка, либо пустую строку
     * @param array $themes
     * @return string
     */
    protected function getDefaultTheme(array $themes): string
    {
        return reset($themes) ?: '';
    }

    /**
     * Получить дефолтную подтему первую из списка, либо пустую строку
     * @param array $subthemes
     * @return string
     */
    protected function getDefaultSubtheme(array $subthemes): string
    {
        return reset($subthemes) ?: '';
    }

    /**
     * Генерирует HTML для блока подтем
     * @param array $subthemes
     * @param string $selectedSubtheme
     * @param string $selectedTheme
     * @return string
     */
    protected function renderSubthemesHtml(array $subthemes, string $selectedSubtheme, string $selectedTheme): string
    {
        $html = '';
        foreach ($subthemes as $subtheme) {
            $activeClass = $subtheme === $selectedSubtheme ? 'selected' : '';
            $url = Url::to(['knowledge/index', 'theme' => $selectedTheme, 'subtheme' => $subtheme]);

            $html .= '<div class="item ' . $activeClass . '">'
                . '<a href="' . $url . '" class="subtheme-link" data-subtheme="' . Html::encode($subtheme) . '">'
                . Html::encode($subtheme)
                . '</a></div>';
        }
        return $html;
    }
}
