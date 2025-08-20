<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/_wdt/styles' => [[['_route' => '_wdt_stylesheet', '_controller' => 'web_profiler.controller.profiler::toolbarStylesheetAction'], null, null, null, false, false, null]],
        '/_profiler' => [[['_route' => '_profiler_home', '_controller' => 'web_profiler.controller.profiler::homeAction'], null, null, null, true, false, null]],
        '/_profiler/search' => [[['_route' => '_profiler_search', '_controller' => 'web_profiler.controller.profiler::searchAction'], null, null, null, false, false, null]],
        '/_profiler/search_bar' => [[['_route' => '_profiler_search_bar', '_controller' => 'web_profiler.controller.profiler::searchBarAction'], null, null, null, false, false, null]],
        '/_profiler/phpinfo' => [[['_route' => '_profiler_phpinfo', '_controller' => 'web_profiler.controller.profiler::phpinfoAction'], null, null, null, false, false, null]],
        '/_profiler/xdebug' => [[['_route' => '_profiler_xdebug', '_controller' => 'web_profiler.controller.profiler::xdebugAction'], null, null, null, false, false, null]],
        '/_profiler/open' => [[['_route' => '_profiler_open_file', '_controller' => 'web_profiler.controller.profiler::openAction'], null, null, null, false, false, null]],
        '/abonne/admin' => [[['_route' => 'app_admin_abonne_index', '_controller' => 'App\\Controller\\AbonneController::indexadmin'], null, ['GET' => 0], null, false, false, null]],
        '/abonne' => [[['_route' => 'app_abonne_index', '_controller' => 'App\\Controller\\AbonneController::index'], null, ['GET' => 0], null, true, false, null]],
        '/abonne/new' => [[['_route' => 'app_abonne_new', '_controller' => 'App\\Controller\\AbonneController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/abonnement' => [[['_route' => 'app_abonnement_index', '_controller' => 'App\\Controller\\AbonnementController::index'], null, ['GET' => 0], null, false, false, null]],
        '/abonnement/new' => [[['_route' => 'app_abonnement_new', '_controller' => 'App\\Controller\\AbonnementController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/admin/utilisateurs/admins' => [[['_route' => 'admin_list', '_controller' => 'App\\Controller\\AdminDashboardController::listAdmins'], null, null, null, false, false, null]],
        '/admin/utilisateurs/Receptionists' => [[['_route' => 'admin_Receptionist_list', '_controller' => 'App\\Controller\\AdminDashboardController::listReceptionists'], null, null, null, false, false, null]],
        '/admin/profile/upload-image' => [[['_route' => 'admin_update_profile_image', '_controller' => 'App\\Controller\\AdminDashboardController::uploadProfileImage'], null, ['POST' => 0], null, false, false, null]],
        '/admin/change-password' => [[['_route' => 'admin_change_password', '_controller' => 'App\\Controller\\AdminDashboardController::changePassword'], null, null, null, false, false, null]],
        '/admin/dashboard' => [[['_route' => 'admin_dashboard', '_controller' => 'App\\Controller\\DashboardAdminController::index'], null, null, null, false, false, null]],
        '/admin/forfait' => [[['_route' => 'admin_forfait_index', '_controller' => 'App\\Controller\\ForfaitController::adminIndex'], null, ['GET' => 0], null, false, false, null]],
        '/admin/forfait/new' => [[['_route' => 'admin_forfait_new', '_controller' => 'App\\Controller\\ForfaitController::adminNew'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/receptionist/forfait' => [[['_route' => 'receptionist_forfait_index', '_controller' => 'App\\Controller\\ForfaitController::receptionistIndex'], null, ['GET' => 0], null, false, false, null]],
        '/paiement' => [[['_route' => 'app_paiement_index', '_controller' => 'App\\Controller\\PaiementController::index'], null, ['GET' => 0], null, false, false, null]],
        '/paiement/new' => [[['_route' => 'app_paiement_new', '_controller' => 'App\\Controller\\PaiementController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/produit' => [[['_route' => 'app_produit_index', '_controller' => 'App\\Controller\\ProduitController::index'], null, ['GET' => 0], null, true, false, null]],
        '/produit/new' => [[['_route' => 'app_produit_new', '_controller' => 'App\\Controller\\ProduitController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/produit/receptionist/list' => [[['_route' => 'app_produit_receptionist_list', '_controller' => 'App\\Controller\\ProduitController::receptionistList'], null, ['GET' => 0], null, false, false, null]],
        '/receptionist' => [[['_route' => 'receptionist_home', '_controller' => 'App\\Controller\\ReceptionistController::index'], null, null, null, true, false, null]],
        '/receptionist/abonne' => [[['_route' => 'receptionist_abonne_index', '_controller' => 'App\\Controller\\ReceptionistController::abonneIndex'], null, null, null, false, false, null]],
        '/receptionist/abonne/new' => [[['_route' => 'receptionist_abonne_new', '_controller' => 'App\\Controller\\ReceptionistController::abonneNew'], null, null, null, false, false, null]],
        '/receptionist/produit' => [[['_route' => 'receptionist_produit_index', '_controller' => 'App\\Controller\\ReceptionistController::produitIndex'], null, null, null, false, false, null]],
        '/receptionist/paiement' => [[['_route' => 'receptionist_paiement_index', '_controller' => 'App\\Controller\\ReceptionistController::paiementIndex'], null, null, null, false, false, null]],
        '/receptionist/paiement/new' => [[['_route' => 'receptionist_paiement_new', '_controller' => 'App\\Controller\\ReceptionistController::paiementNew'], null, null, null, false, false, null]],
        '/receptionist/abonnement' => [[['_route' => 'receptionist_abonnement_index', '_controller' => 'App\\Controller\\ReceptionistController::abonnementIndex'], null, null, null, false, false, null]],
        '/receptionist/abonnement/new' => [[['_route' => 'receptionist_abonnement_new', '_controller' => 'App\\Controller\\ReceptionistController::abonnementNew'], null, null, null, false, false, null]],
        '/receptionist/receptionist/profile/update-image' => [[['_route' => 'receptionist_update_profile_image', '_controller' => 'App\\Controller\\ReceptionistController::updateProfileImage'], null, ['POST' => 0], null, false, false, null]],
        '/receptionist/receptionist/change-password' => [[['_route' => 'receptionist_change_password', '_controller' => 'App\\Controller\\ReceptionistController::changePassword'], null, null, null, false, false, null]],
        '/register' => [[['_route' => 'app_register', '_controller' => 'App\\Controller\\RegistrationController::register'], null, null, null, false, false, null]],
        '/' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/logout' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
        '/profile' => [[['_route' => 'user_profile', '_controller' => 'App\\Controller\\SecurityController::profile'], null, null, null, false, false, null]],
        '/stock' => [[['_route' => 'app_stock_index', '_controller' => 'App\\Controller\\StockController::index'], null, ['GET' => 0], null, true, false, null]],
        '/stock/new' => [[['_route' => 'app_stock_new', '_controller' => 'App\\Controller\\StockController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_(?'
                    .'|error/(\\d+)(?:\\.([^/]++))?(*:38)'
                    .'|wdt/([^/]++)(*:57)'
                    .'|profiler/(?'
                        .'|font/([^/\\.]++)\\.woff2(*:98)'
                        .'|([^/]++)(?'
                            .'|/(?'
                                .'|search/results(*:134)'
                                .'|router(*:148)'
                                .'|exception(?'
                                    .'|(*:168)'
                                    .'|\\.css(*:181)'
                                .')'
                            .')'
                            .'|(*:191)'
                        .')'
                    .')'
                .')'
                .'|/a(?'
                    .'|bonne(?'
                        .'|/(?'
                            .'|admin/([^/]++)(*:233)'
                            .'|([^/]++)(?'
                                .'|(*:252)'
                                .'|/edit(*:265)'
                                .'|(*:273)'
                            .')'
                        .')'
                        .'|ment/([^/]++)(?'
                            .'|(*:299)'
                            .'|/edit(*:312)'
                            .'|(*:320)'
                        .')'
                    .')'
                    .'|dmin/forfait/([^/]++)(?'
                        .'|(*:354)'
                        .'|/edit(*:367)'
                        .'|(*:375)'
                    .')'
                .')'
                .'|/receptionist/(?'
                    .'|forfait/([^/]++)(*:418)'
                    .'|abonne(?'
                        .'|/([^/]++)(?'
                            .'|(*:447)'
                            .'|/(?'
                                .'|edit(*:463)'
                                .'|delete(*:477)'
                            .')'
                        .')'
                        .'|ment/([^/]++)(?'
                            .'|(*:503)'
                            .'|/(?'
                                .'|edit(*:519)'
                                .'|delete(*:533)'
                            .')'
                        .')'
                    .')'
                    .'|paiement/([^/]++)(?'
                        .'|/(?'
                            .'|edit(*:572)'
                            .'|delete(*:586)'
                        .')'
                        .'|(*:595)'
                    .')'
                .')'
                .'|/notification/([^/]++)/read(*:632)'
                .'|/p(?'
                    .'|aiement/([^/]++)(?'
                        .'|(*:664)'
                        .'|/edit(*:677)'
                        .'|(*:685)'
                    .')'
                    .'|roduit/([^/]++)(?'
                        .'|(*:712)'
                        .'|/edit(*:725)'
                        .'|(*:733)'
                    .')'
                .')'
                .'|/stock/([^/]++)(?'
                    .'|(*:761)'
                    .'|/edit(*:774)'
                    .'|(*:782)'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        38 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        57 => [[['_route' => '_wdt', '_controller' => 'web_profiler.controller.profiler::toolbarAction'], ['token'], null, null, false, true, null]],
        98 => [[['_route' => '_profiler_font', '_controller' => 'web_profiler.controller.profiler::fontAction'], ['fontName'], null, null, false, false, null]],
        134 => [[['_route' => '_profiler_search_results', '_controller' => 'web_profiler.controller.profiler::searchResultsAction'], ['token'], null, null, false, false, null]],
        148 => [[['_route' => '_profiler_router', '_controller' => 'web_profiler.controller.router::panelAction'], ['token'], null, null, false, false, null]],
        168 => [[['_route' => '_profiler_exception', '_controller' => 'web_profiler.controller.exception_panel::body'], ['token'], null, null, false, false, null]],
        181 => [[['_route' => '_profiler_exception_css', '_controller' => 'web_profiler.controller.exception_panel::stylesheet'], ['token'], null, null, false, false, null]],
        191 => [[['_route' => '_profiler', '_controller' => 'web_profiler.controller.profiler::panelAction'], ['token'], null, null, false, true, null]],
        233 => [[['_route' => 'app_admin_abonne_show', '_controller' => 'App\\Controller\\AbonneController::showadmin'], ['id'], null, null, false, true, null]],
        252 => [[['_route' => 'app_abonne_show', '_controller' => 'App\\Controller\\AbonneController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        265 => [[['_route' => 'app_abonne_edit', '_controller' => 'App\\Controller\\AbonneController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        273 => [[['_route' => 'app_abonne_delete', '_controller' => 'App\\Controller\\AbonneController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        299 => [[['_route' => 'app_abonnement_show', '_controller' => 'App\\Controller\\AbonnementController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        312 => [[['_route' => 'app_abonnement_edit', '_controller' => 'App\\Controller\\AbonnementController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        320 => [[['_route' => 'app_abonnement_delete', '_controller' => 'App\\Controller\\AbonnementController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        354 => [[['_route' => 'admin_forfait_show', '_controller' => 'App\\Controller\\ForfaitController::adminShow'], ['id'], ['GET' => 0], null, false, true, null]],
        367 => [[['_route' => 'admin_forfait_edit', '_controller' => 'App\\Controller\\ForfaitController::adminEdit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        375 => [[['_route' => 'admin_forfait_delete', '_controller' => 'App\\Controller\\ForfaitController::adminDelete'], ['id'], ['POST' => 0], null, false, true, null]],
        418 => [[['_route' => 'receptionist_forfait_show', '_controller' => 'App\\Controller\\ForfaitController::receptionistShow'], ['id'], ['GET' => 0], null, false, true, null]],
        447 => [[['_route' => 'receptionist_abonne_show', '_controller' => 'App\\Controller\\ReceptionistController::abonneShow'], ['id'], null, null, false, true, null]],
        463 => [[['_route' => 'receptionist_abonne_edit', '_controller' => 'App\\Controller\\ReceptionistController::abonneEdit'], ['id'], null, null, false, false, null]],
        477 => [[['_route' => 'receptionist_abonne_delete', '_controller' => 'App\\Controller\\ReceptionistController::abonneDelete'], ['id'], ['POST' => 0], null, false, false, null]],
        503 => [[['_route' => 'receptionist_abonnement_show', '_controller' => 'App\\Controller\\ReceptionistController::abonnementShow'], ['id'], null, null, false, true, null]],
        519 => [[['_route' => 'receptionist_abonnement_edit', '_controller' => 'App\\Controller\\ReceptionistController::abonnementEdit'], ['id'], null, null, false, false, null]],
        533 => [[['_route' => 'receptionist_abonnement_delete', '_controller' => 'App\\Controller\\ReceptionistController::abonnementDelete'], ['id'], ['POST' => 0], null, false, false, null]],
        572 => [[['_route' => 'receptionist_paiement_edit', '_controller' => 'App\\Controller\\ReceptionistController::paiementEdit'], ['id'], null, null, false, false, null]],
        586 => [[['_route' => 'receptionist_paiement_delete', '_controller' => 'App\\Controller\\ReceptionistController::paiementDelete'], ['id'], ['POST' => 0], null, false, false, null]],
        595 => [[['_route' => 'receptionist_paiement_show', '_controller' => 'App\\Controller\\ReceptionistController::paiementShow'], ['id'], null, null, false, true, null]],
        632 => [[['_route' => 'notification_read', '_controller' => 'App\\Controller\\NotificationController::read'], ['id'], ['POST' => 0], null, false, false, null]],
        664 => [[['_route' => 'app_paiement_show', '_controller' => 'App\\Controller\\PaiementController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        677 => [[['_route' => 'app_paiement_edit', '_controller' => 'App\\Controller\\PaiementController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        685 => [[['_route' => 'app_paiement_delete', '_controller' => 'App\\Controller\\PaiementController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        712 => [[['_route' => 'app_produit_show', '_controller' => 'App\\Controller\\ProduitController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        725 => [[['_route' => 'app_produit_edit', '_controller' => 'App\\Controller\\ProduitController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        733 => [[['_route' => 'app_produit_delete', '_controller' => 'App\\Controller\\ProduitController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        761 => [[['_route' => 'app_stock_show', '_controller' => 'App\\Controller\\StockController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        774 => [[['_route' => 'app_stock_edit', '_controller' => 'App\\Controller\\StockController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        782 => [
            [['_route' => 'app_stock_delete', '_controller' => 'App\\Controller\\StockController::delete'], ['id'], ['POST' => 0], null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
