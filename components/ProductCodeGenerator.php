<?php

namespace app\components;

use app\models\Product;  // Importa o modelo Product para poder consultar o banco.

/**
 * Classe responsável por gerar o código do produto seguindo a regra:
 *
 *   code = type + 000 + N
 *
 * Onde:
 *  - type é o ID numérico do tipo (2 dígitos com zero à esquerda).
 *  - N é um número sequencial de 4 dígitos para aquele tipo.
 *
 * Exemplos:
 *   type = 1 (Dress), último código = 010004 -> próximo = 010005
 *   type = 2 (Skirt), sem códigos anteriores -> primeiro = 020001
 */
class ProductCodeGenerator
{
    /**
     * Gera o próximo código para um determinado type_id.
     *
     * @param int $typeId ID numérico do tipo de produto.
     * @return string Código gerado (ex: '010001', '010005', '020001').
     */
    public static function generateCode($typeId)
    {
        // Converte o typeId para inteiro, garantindo um formato consistente.
        // Conteúdo de retorno: inteiro (ex: 1, 2, 3...).
        $typeId = (int) $typeId;

        // Busca o último produto desse tipo, ordenado pelo código em ordem decrescente.
        // Isso nos permite pegar sempre o maior código existente para aquele type_id.
        // Conteúdo de retorno:
        //  - instância de Product ou
        //  - null se não existir nenhum produto com esse tipo.
        $lastProduct = Product::find()
            ->where(['type_id' => $typeId])
            ->orderBy(['code' => SORT_DESC])
            ->one();

        if ($lastProduct && $lastProduct->code) {
            // Extrai os últimos 4 dígitos do código atual.
            // Ex.: code = '010004' -> substr(..., -4) = '0004'
            // Conteúdo de retorno: string com os últimos 4 dígitos.
            $lastNumberStr = substr($lastProduct->code, -4);

            // Converte essa string para inteiro: '0004' -> 4.
            // Conteúdo de retorno: inteiro 4.
            $lastNumber = (int) $lastNumberStr;

            // Incrementa em 1 para obter o próximo número da sequência.
            // Conteúdo de retorno: inteiro 5.
            $nextNumber = $lastNumber + 1;
        } else {
            // Se não há produtos desse tipo ainda, começamos em 1.
            // Conteúdo de retorno: inteiro 1.
            $nextNumber = 1;
        }

        // Monta a parte do tipo com 2 dígitos, preenchendo com zero à esquerda.
        // Ex.: typeId = 1 -> '01'; typeId = 12 -> '12'.
        // Conteúdo de retorno: string de 2 caracteres.
        $typePart = str_pad((string) $typeId, 2, '0', STR_PAD_LEFT);

        // Monta a parte numérica com 4 dígitos.
        // Ex.: nextNumber = 5 -> '0005'; nextNumber = 42 -> '0042'.
        // Conteúdo de retorno: string de 4 caracteres.
        $numberPart = str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

        // Concatena as duas partes para formar o código final.
        // Ex.: '01' . '0005' -> '010005'.
        // Conteúdo de retorno: string final do código.
        return $typePart . $numberPart;
    }
}