<?php

namespace app\models;

use yii\db\ActiveRecord;
use DateTime;

/**
 * Modelo Person (tabela 'person').
 *
 * Campos:
 * - id (int, PK)
 * - first_name (string, obrigatório)
 * - birthdate (date, obrigatório)
 * - gender (string(1), opcional)
 * - created_at / updated_at (int), opcionais
 */
class Person extends ActiveRecord
{
    /**
     * @return string Nome da tabela ('person').
     */
    public static function tableName()
    {
        // Conteúdo de retorno: string 'person'.
        return 'person';
    }

    /**
     * Regras de validação da Person.
     *
     * @return array Regras de validação.
     */
    public function rules()
    {
        // Conteúdo de retorno: array de regras.
        return [
            [['first_name', 'birthdate'], 'required'],          // first_name e birthdate obrigatórios.
            ['first_name', 'string', 'max' => 145],             // Limite de tamanho.
            ['gender', 'string', 'max' => 1],                   // M / F / outro.
            ['birthdate', 'date', 'format' => 'php:Y-m-d'],     // Data válida.
        ];
    }

    /**
     * Labels amigáveis.
     *
     * @return array Array de labels.
     */
    public function attributeLabels()
    {
        // Conteúdo de retorno: array associativo.
        return [
            'id'         => 'ID',
            'first_name' => 'First Name',
            'birthdate'  => 'Birthdate',
            'gender'     => 'Gender',
        ];
    }

    /**
     * Relação com Customer via customer_person (N:N).
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCustomers()
    {
        // hasMany → uma Person pode estar ligada a vários Customers.
        // viaTable → usa a tabela de junção customer_person.
        // Conteúdo de retorno: ActiveQuery.
        return $this->hasMany(Customer::class, ['id' => 'customer_id'])
            ->viaTable('customer_person', ['person_id' => 'id']);
    }

    /**
     * Relação com a tabela de junção customer_person.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCustomerPersons()
    {
        // Conteúdo de retorno: ActiveQuery para vários CustomerPerson.
        return $this->hasMany(CustomerPerson::class, ['person_id' => 'id']);
    }

    /**
     * Calcula a idade da pessoa.
     *
     * @return int|null Idade em anos ou null se não houver birthdate.
     */
    public function getAge()
    {
        if (empty($this->birthdate)) {
            return null;
        }

        $birth = new DateTime($this->birthdate);
        $today = new DateTime('today');
        $diff  = $today->diff($birth);

        // Conteúdo de retorno: inteiro com a idade.
        return $diff->y;
    }
    public function afterSave($insert, $changedAttributes)
    {
        Yii::$app->cache->delete('customer_list_with_persons');
        return parent::afterSave($insert, $changedAttributes);
    }

    public function afterDelete()
    {
        Yii::$app->cache->delete('customer_list_with_persons');
        return parent::afterDelete();
    }
}