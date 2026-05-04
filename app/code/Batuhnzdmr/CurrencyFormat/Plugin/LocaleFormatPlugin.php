<?php
namespace Batuhnzdmr\CurrencyFormat\Plugin;

class LocaleFormatPlugin
{
    /**
     * @param \Magento\Framework\Locale\Format $subject
     * @param array $result
     * @return array
     */
    public function afterGetPriceFormat(\Magento\Framework\Locale\Format $subject, $result)
    {
        // Mevcut formatı güvenli bir şekilde değiştiriyoruz
        // Genellikle varsayılan format %s%v (₺100.00) şeklindedir
        if (isset($result['pattern'])) {
            // Eğer %s ve %v bitişikse araya boşluk koyarak yer değiştirir
            $result['pattern'] = str_replace(['%s%v', '%s %v'], '%v %s', $result['pattern']);
        }
        
        return $result;
    }
}