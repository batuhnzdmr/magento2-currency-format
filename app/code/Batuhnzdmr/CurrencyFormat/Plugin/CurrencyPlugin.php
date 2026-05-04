<?php

namespace Batuhnzdmr\CurrencyFormat\Plugin;

class CurrencyPlugin
{
    public function afterFormatTxt(\Magento\Directory\Model\Currency $subject, $result)
    {
        $symbol = '₺';
        if(strpos($result, $symbol) !== false)
        {
            $cleanResult = str_replace([$symbol, "\xc2\xa0", '&nbsp;'], '', $result);
            $result = trim($cleanResult) . ' ' . $symbol;
        }
        return $result;
    }
}