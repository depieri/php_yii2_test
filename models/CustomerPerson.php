<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Modelo da tabela de junção customer_person.
 *
 * Campos:
 * - id (int, PK)
 * - customer_id (int, FK obrigatório)
 * - person_id (int, FK obrigatório)
 * - relationship (string, obrigatório)
 * - created_at / updated_at (int), opcionais
 */
class CustomerPerson extends ActiveRecord
{
    /**
     * @return string Nome da tabela ('customer_person').
     */
    public static function tableName()
    {
        // Conteúdo de retorno: string 'customer_person'.
        return 'customer_person';
    }

    /**
     * Regras de validação.
     *
     * @return array Regras para os atributos.
     */
    public function rules()
    {
        // Conteúdo de retorno: array com regras.
        return [
            [['customer_id', 'person_id', 'relationship'], 'required'], // Campos obrigatórios.
            [['customer_id', 'person_id'], 'integer'],                  // IDs inteiros.
            ['relationship', 'string', 'max' => 145],                   // Tamanho da relação.
        ];
    }

    /**
     * Labels amigáveis.
     *
     * @return array
     */
    public function attributeLabels()
    {
        // Conteúdo de retorno: array de labels.
        return [
            'id'           => 'ID',
            'customer_id'  => 'Customer',
            'person_id'    => 'Person',
            'relationship' => 'Relationship',
        ];
    }

    /**
     * Relação com Customer.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCustomer()
    {
        // hasOne → cada linha da tabela de junção pertence a um único Customer.
        // Conteúdo de retorno: ActiveQuery.
        return $this->hasOne(Customer::class, ['id' => 'customer_id']);
    }

    /**
     * Relação com Person.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPerson()
    {
        // hasOne → cada linha da tabela de junção está ligada a uma única Person.
        // Conteúdo de retorno: ActiveQuery.
        return $this->hasOne(Person::class, ['id' => 'person_id']);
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