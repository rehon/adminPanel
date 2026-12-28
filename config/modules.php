<?php

return [
  /*
  | --------------------
  | Module Configuration
  | --------------------
  */

  'auto_discover' => true,

  'enabled' => [
    /*
    | ----
    | Main
    | ----
    */
    'Dashboard'     => true,
    'Content'       => true,
    'Contacts'      => true,
    'Services'      => false,
    'Portfolio'     => false,
    'Posts'         => false,
    'Documents'     => false,
    'Files'         => true,

    /*
    | -------
    | Catalog
    | -------
    */
    'Products'      => true,
    'Categories'    => true,
    'Attributes'    => true,
    'Filters'       => true,
    'Sorting'       => true,

    /*
    | ----
    | Sell
    | ----
    */
    'Requests'      => false,
    'Orders'        => false,
    'Customers'     => false,
    'Payments'      => false,
    'Delivery'      => false,
    'Discounts'     => false,
    'Calculators'   => false,
    'Inventory'     => false,

    /*
    | -----
    | Other 
    | -----
    */
    'Booking'       => false,
    'Schedule'      => false,
    'Courses'       => false,
    'Lessons'       => false,
    'Subscriptions' => false,
    'Accounts'      => false,
    'Reviews'       => false,
    'FAQ'           => false,

    /*
    | ------
    | System
    | ------
    */
    'Users'         => true,
    'Roles'         => true,
    'Settings'      => true,
    'Logs'          => false,
    'Notifications' => false,
    'Integrations'  => false,
    'Import'        => false,
    'Export'        => false,
  ],

  'disabled' => [],
];