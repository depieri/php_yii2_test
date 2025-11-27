<?php

namespace app\models;

use yii\db\ActiveRecord;          // Importa a classe base para ActiveRecord.
use app\components\ProductCodeGenerator; // Importa o serviço responsável por gerar o código.

/**
 * Classe Product representa a tabela "product".
 *
 * Campos principais usados neste exercício:
 * @property int $id            ID do produto.
 * @property int|null $type_id  Tipo do produto (id numérico).
 * @property string $name       Nome do produto.
 * @property string|null $description Descrição opcional.
 * @property string $code       Código gerado automaticamente (ex: 010004).
 * @property float $price       Preço do produto.
 */
class Product extends ActiveRecord
{
    /**
     * Retorna o nome da tabela associada a este ActiveRecord.
     *
     * @return string Nome da tabela: 'product'.
     */
    public static function tableName()
    {
        // Conteúdo de retorno: string 'product'.
        return 'product';
    }

    /**
     * Regras de validação para os atributos do modelo.
     *
     * @return array Lista de regras de validação.
     */
    public function rules()
    {
        // Conteúdo de retorno: array de arrays com as regras.
        return [
            // name, type_id e price são obrigatórios.
            [['name', 'type_id', 'price'], 'required'],

            // Normaliza preço permitindo vírgula como separador decimal antes de validar.
            ['price', 'filter', 'filter' => function ($value) {
                if (is_string($value)) {
                    // Remove espaços e trata milhar/decimal no formato pt-BR.
                    $value = str_replace([" ", "\u{00A0}"], '', $value);
                    if (strpos($value, ',') !== false && strpos($value, '.') !== false) {
                        $value = str_replace('.', '', $value); // remove separador de milhar
                    }
                    if (strpos($value, ',') !== false) {
                        $value = str_replace(',', '.', $value); // vírgula -> ponto decimal
                    }
                }
                return $value;
            }],

            // type_id deve ser inteiro.
            ['type_id', 'integer'],

            // price deve ser numérico; aceita vírgula ou ponto na validação cliente/servidor.
            ['price', 'number',
                'numberPattern' => '/^\\d{1,8}(?:[\\.,]\\d{1,2})?$/',
                'message' => 'Informe um valor numérico (use vírgula ou ponto).',
            ],

            // name é uma string de no máximo 245 caracteres.
            ['name', 'string', 'max' => 245],

            // description é um texto livre.
            ['description', 'string'],

            // code é uma string (vai ser preenchida automaticamente no beforeSave).
            ['code', 'string', 'max' => 10],
        ];
    }

    /**
     * Rótulos dos atributos, utilizados nas views e forms.
     *
     * @return array Array associativo atributo => rótulo.
     */
    public function attributeLabels()
    {
        // Conteúdo de retorno: array associativo com labels amigáveis.
        return [
            'id'       => 'ID',
            'name'     => 'Nome do Produto',
            'type_id'  => 'Tipo do Produto',
            'price'    => 'Preço',
            'code'     => 'Código',
            'description' => 'Descrição',
        ];
    }

    /**
     * Método de auxílio para obter a lista de tipos de produto.
     * Aqui usamos tipos "aleatórios" conforme solicitado (Dress, Skirt, etc),
     * mapeando o ID numérico (type_id) para um nome legível.
     *
     * @return array Array associativo [type_id => nome do tipo].
     */
    public static function getTypeOptions()
    {
        // Conteúdo de retorno: array, por exemplo [1 => 'Dress', 2 => 'Skirt', ...].
        return [
            1 => 'Vestido',
            2 => 'Saia',
            3 => 'Camisa',
            4 => 'Sapatos',
        ];
    }

    /**
     * Antes de salvar o registro no banco, garante que o campo "code"
     * seja preenchido de acordo com a regra:
     *   type + 000 + N  (ex: 010004, 010005, 020001, etc).
     *
     * @param bool $insert true se for um novo registro, false se for update.
     * @return bool true para continuar o save, false para abortar.
     */
    public function beforeSave($insert)
    {
        // Chama primeiro a implementação pai (ActiveRecord::beforeSave).
        // Conteúdo de retorno: boolean que indica se o save pode continuar.
        if (!parent::beforeSave($insert)) {
            return false;
        }

        // Só gera código automaticamente na criação (insert).
        if ($insert) {
            // Gera o código com base no type_id atual.
            // Conteúdo de retorno: string do tipo '010001', '020001', etc.
            $this->code = ProductCodeGenerator::generateCode($this->type_id);
        }

        // Se chegou até aqui, o save pode continuar.
        // Conteúdo de retorno: true.
        return true;
    }
}
