<?php
namespace Dev\FixLocale\Plugin;

class TranslatedListsPlugin
{
    /**
     * Around plugin for getCountryTranslation to avoid warnings (converted to exceptions) breaking admin pages.
     *
     * @param \Magento\Framework\Locale\TranslatedLists $subject
     * @param callable $proceed
     * @param string $value
     * @param string|null $locale
     * @return string|null
     */
    public function aroundGetCountryTranslation($subject, callable $proceed, $value, $locale = null)
    {
        try {
            return $proceed($value, $locale);
        } catch (\Throwable $e) {
            // Return null when translation cannot be loaded to avoid breaking UI generation
            return null;
        }
    }
}
