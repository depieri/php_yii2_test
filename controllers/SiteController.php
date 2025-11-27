<?php

namespace app\controllers;  // Define o namespace deste controller.
// Conteúdo de retorno: nenhum (é apenas declaração de namespace).

use Yii;                            // Facade principal do Yii.
// Conteúdo de retorno: nenhum (import de classe).
use yii\web\Controller;             // Classe base para controllers web.
// Conteúdo de retorno: nenhum (import de classe).
use yii\filters\AccessControl;      // Filtro de controle de acesso.
// Conteúdo de retorno: nenhum (import de classe).
use yii\filters\VerbFilter;         // Filtro para restringir verbos HTTP.
// Conteúdo de retorno: nenhum (import de classe).
use app\models\LoginForm;           // Modelo do formulário de login.
// Conteúdo de retorno: nenhum (import de classe).
use app\models\ContactForm;         // Modelo do formulário de contato (padrão do template).
// Conteúdo de retorno: nenhum (import de classe).

/**
 * SiteController gerencia as ações principais do site:
 * - index (dashboard pós-login)
 * - login/logout
 * - contact, about, etc.
 */
class SiteController extends Controller
{
    /**
     * Define os behaviors (comportamentos) do controller.
     * Aqui configuramos AccessControl e VerbFilter.
     *
     * @return array Configuração dos behaviors.
     */
    public function behaviors()
    {
        // Conteúdo de retorno: array associativo com configuração dos behaviors.
        return [
            'access' => [
                'class' => AccessControl::class,
                // 'only' define para quais actions o AccessControl se aplica.
                // Neste caso: 'logout' e 'index' (dashboard pós-login).
                // Conteúdo de retorno: array ['logout', 'index'].
                'only' => ['logout', 'index'],
                'rules' => [
                    [
                        // Esta regra permite acesso às actions 'login' e 'error'
                        // para qualquer usuário (guest ou autenticado).
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        // Esta regra permite acesso às actions 'logout' e 'index'
                        // apenas para usuários autenticados ('@').
                        // Conteúdo de retorno: array ['logout', 'index'].
                        'actions' => ['logout', 'index'],
                        // Conteúdo de retorno: boolean true.
                        'allow' => true,
                        // '@' significa "usuário autenticado".
                        // Conteúdo de retorno: array ['@'].
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    // Garante que logout só pode ser feito com POST (boa prática).
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Define as actions externas (por exemplo, página de erro e captcha).
     *
     * @return array Configuração das actions externas.
     */
    public function actions()
    {
        // Conteúdo de retorno: array associativo de actions.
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
     * Action da página inicial (dashboard pós-login).
     *
     * @return string HTML renderizado da view 'index'.
     */
    public function actionIndex()
    {
        // Renderiza a view 'index' em views/site/index.php.
        // Conteúdo de retorno: string com o HTML da página.
        return $this->render('index');
    }

    /**
     * Action de login do usuário.
     *
     * @return string|\yii\web\Response
     *   - string com o HTML do formulário de login
     *   - ou Response de redirecionamento após login bem-sucedido.
     */
    public function actionLogin()
    {
        // Se o usuário já está autenticado, redireciona para a página inicial.
        if (!Yii::$app->user->isGuest) {
            // Conteúdo de retorno: objeto yii\web\Response com redirect para home.
            return $this->goHome();
        }

        // Cria instância do modelo de formulário de login.
        // Conteúdo de retorno: objeto LoginForm.
        $model = new LoginForm();

        // Tenta carregar os dados do POST no modelo e executar o login.
        // $model->load(...) retorna true se encontrou dados no POST.
        // $model->login() retorna true se a autenticação for bem-sucedida.
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            // Após login bem-sucedido, redireciona para a home (site/index).
            // Diferente do padrão (goBack), aqui queremos ir para a tela vazia com link de produto.
            // Conteúdo de retorno: objeto yii\web\Response com redirect.
            return $this->goHome();
        }

        // Se houve falha de validação ou não é POST, limpa o campo de senha.
        $model->password = '';

        // Renderiza a view 'login' passando o modelo para o formulário.
        // Conteúdo de retorno: string com o HTML do formulário de login.
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Action de logout do usuário.
     *
     * @return \yii\web\Response Redireciona para a home após logout.
     */
    public function actionLogout()
    {
        // Faz o logout do usuário atual.
        // Conteúdo de retorno: void.
        Yii::$app->user->logout();

        // Redireciona para a home (por padrão, site/index).
        // Conteúdo de retorno: objeto yii\web\Response.
        return $this->goHome();
    }

    /**
     * Action da página "Contact" (template padrão).
     *
     * @return string|\yii\web\Response
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail(Yii::$app->params['adminEmail'])) {
                Yii::$app->session->setFlash('contactFormSubmitted');
            } else {
                Yii::$app->session->setFlash('contactFormError');
            }

            return $this->refresh();
        }

        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Action da página "About" (template padrão).
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }
}
