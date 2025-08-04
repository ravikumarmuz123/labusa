/**
 * @file
 * Adds event listener to follow changes in Google Consent mode.
 *
 * @see https://support.cookieinformation.com/en/articles/8886647-consent-mode-v2-implementation
 *
 */

window.addEventListener('CookieInformationConsentGiven', function (event) {
  if (CookieInformation.getConsentGivenFor('cookie_cat_statistic')) {
    gtag('consent', 'update', {'analytics_storage': 'granted'});
  }
  if (CookieInformation.getConsentGivenFor('cookie_cat_marketing')) {
    gtag('consent', 'update', {'ad_storage': 'granted'});
    gtag('consent', 'update', {'ad_user_data': 'granted'});
    gtag('consent', 'update', {'ad_personalization': 'granted'});
  }
}, false);