<?php
/**
 * Payment configuration for donations
 */

define('PP_BANK_NAME', 'GCB Bank Ghana');
define('PP_ACCOUNT_NAME', 'PlasticPollutions - Pentecost University');
define('PP_ACCOUNT_NUMBER', '6012345678901');
define('PP_BRANCH', 'Sowutuom, Accra');

define('PP_DONATION_CAUSES', [
    'Ocean Cleanup',
    'Recycling Programs',
    'Wildlife Protection',
    'Community Awareness',
    'Policy Advocacy',
]);

define('PP_MOMO_NETWORKS', [
    'MTN' => ['image' => 'Images/MTN1.jpg', 'number' => '0551234567'],
    'AirtelTigo' => ['image' => 'Images/AirtelTigo.jpg', 'number' => '0271234567'],
    'Telecel' => ['image' => 'Images/Telecel.jpg', 'number' => '0201234567'],
]);
