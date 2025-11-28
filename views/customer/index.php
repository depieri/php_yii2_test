<?php
/**
 * @var yii\web\View $this
 * @var app\models\Customer[] $customers
 */

use yii\helpers\Html;

// Título da página.
$this->title = 'Clientes e Pessoas Relacionadas';
?>

<h1><?= Html::encode($this->title) ?></h1>

<p>Abaixo está a lista de clientes e das pessoas vinculadas a eles.</p>

<?php if (empty($customers)): ?>
    <p><em>Nenhum cliente encontrado.</em></p>
<?php else: ?>

    <?php foreach ($customers as $customer): ?>
        <div style="border:1px solid #ccc; margin-bottom:15px; padding:10px;">

            <h3>Cliente</h3>
            <ul>
                <li><strong>Nome completo:</strong>
                    <?= Html::encode($customer->fullname) ?>
                </li>
                <li><strong>Data de nascimento:</strong>
                    <?= Html::encode($customer->birthdate) ?>
                </li>
                <li><strong>Idade:</strong>
                    <?= $customer->age !== null ? Html::encode($customer->age) . ' anos' : 'N/D' ?>
                </li>
            </ul>

            <h4>Pessoas relacionadas</h4>

            <?php if (empty($customer->customerPersons)): ?>
                <p><em>Nenhuma pessoa relacionada.</em></p>
            <?php else: ?>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Vínculo</th>
                            <th>Data de nascimento</th>
                            <th>Idade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customer->customerPersons as $link): ?>
                            <?php $person = $link->person; ?>
                            <?php if ($person === null) continue; ?>

                            <tr>
                                <td>
                                    <?= Html::encode($person->first_name) ?>
                                </td>
                                <td>
                                    <?= Html::encode($link->relationship) ?>
                                </td>
                                <td>
                                    <?= Html::encode($person->birthdate) ?>
                                </td>
                                <td>
                                    <?= $person->age !== null ? Html::encode($person->age) . ' anos' : 'N/D' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

        </div>
    <?php endforeach; ?>

<?php endif; ?>
