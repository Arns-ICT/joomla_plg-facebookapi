<?php

// no direct access
defined( '_JEXEC' ) or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Factory;


class PlgSystemFacebookApi extends CMSPlugin
{
	public function onBeforeCompileHead(): bool
	{
		$document = Factory::getDocument();
		$language = Factory::getLanguage();

		// Convert Joomla language tag to Facebook format
		$currentLanguage = str_replace('-', '_', $language->getTag());

		// Get plugin parameters
		$gdprStatus = (int) $this->params->get('gdpr_status', 0);
		$gdprCookieName = $this->params->get('gdpr_cookie_name', 'cookieconsent_status');
		$gdprCookieValue = $this->params->get('gdpr_cookie_value', 'allow');

		$scriptUrl = 'https://connect.facebook.net/' . $currentLanguage . '/sdk.js#xfbml=1&version=v23.0';

		// GDPR logic
		if ($gdprStatus === 0 || ($_COOKIE[$gdprCookieName] ?? '') === $gdprCookieValue)
		{
			$document->addScript($scriptUrl);
		}

		return true;
	}
}
?>