<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\KnowledgeBase;
use app\models\LoginForm;
use app\models\ContactForm;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage with knowledge base.
     *
     * @return string|Response
     */
    public function actionIndex()
    {
        $kb = new KnowledgeBase();

        $themes = $kb->getThemes();
        $selectedTheme = Yii::$app->request->get('theme', $this->getDefault($themes));

        $subthemes = $kb->getSubthemes($selectedTheme);
        $selectedSubtheme = Yii::$app->request->get('subtheme', $this->getDefault($subthemes));

        $content = $kb->getContent($selectedTheme, $selectedSubtheme);

        if (Yii::$app->request->isAjax) {
            return $this->asJson([
                'subthemesHtml' => $this->renderSubthemes($subthemes, $selectedSubtheme, $selectedTheme),
                'content' => $content,
            ]);
        }

        return $this->render('index', compact('themes', 'subthemes', 'selectedTheme', 'selectedSubtheme', 'content'));
    }

    /**
     * Returns first element of array or empty string if none.
     *
     * @param array $items
     * @return string
     */
    protected function getDefault(array $items): string
    {
        return reset($items) ?: '';
    }

    /**
     * Renders HTML for subthemes list with active class.
     *
     * @param array $subthemes
     * @param string $selectedSubtheme
     * @param string $selectedTheme
     * @return string
     */
    protected function renderSubthemes(array $subthemes, string $selectedSubtheme, string $selectedTheme): string
    {
        $html = '';
        foreach ($subthemes as $subtheme) {
            $activeClass = ($subtheme === $selectedSubtheme) ? 'selected' : '';
            $url = Url::to(['site/index', 'theme' => $selectedTheme, 'subtheme' => $subtheme]);
            $html .= '<div class="item ' . $activeClass . '">'
                . '<a href="' . $url . '" class="subtheme-link" data-subtheme="' . Html::encode($subtheme) . '">'
                . Html::encode($subtheme)
                . '</a></div>';
        }
        return $html;
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', ['model' => $model]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');
            return $this->refresh();
        }
        return $this->render('contact', ['model' => $model]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }
}
