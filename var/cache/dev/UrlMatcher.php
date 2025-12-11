<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/_profiler' => [[['_route' => '_profiler_home', '_controller' => 'web_profiler.controller.profiler::homeAction'], null, null, null, true, false, null]],
        '/_profiler/search' => [[['_route' => '_profiler_search', '_controller' => 'web_profiler.controller.profiler::searchAction'], null, null, null, false, false, null]],
        '/_profiler/search_bar' => [[['_route' => '_profiler_search_bar', '_controller' => 'web_profiler.controller.profiler::searchBarAction'], null, null, null, false, false, null]],
        '/_profiler/phpinfo' => [[['_route' => '_profiler_phpinfo', '_controller' => 'web_profiler.controller.profiler::phpinfoAction'], null, null, null, false, false, null]],
        '/_profiler/open' => [[['_route' => '_profiler_open_file', '_controller' => 'web_profiler.controller.profiler::openAction'], null, null, null, false, false, null]],
        '/provincia' => [[['_route' => 'app_provincia_index', '_controller' => 'App\\Controller\\ProvinciaController::index'], null, null, null, false, false, null]],
        '/regim' => [[['_route' => 'app_regim_obtenerpublic', '_controller' => 'App\\Controller\\RegimController::obtenerPublic'], null, null, null, false, false, null]],
        '/delete_centre' => [[['_route' => 'delete_centre_app', '_controller' => 'App\\Controller\\CentreController::deleteCentre'], null, null, null, false, false, null]],
        '/centres' => [[['_route' => 'select_all_centre_app', '_controller' => 'App\\Controller\\CentreController::centres'], null, null, null, false, false, null]],
        '/name_centres' => [[['_route' => 'name_centres', '_controller' => 'App\\Controller\\CentreController::nameCentres'], null, null, null, false, false, null]],
        '/centre_provincia' => [[['_route' => 'app_centre_provincia', '_controller' => 'App\\Controller\\CentreController::centresProvincia'], null, null, null, false, false, null]],
        '/centres_valencia_names' => [[['_route' => 'centres_valencia_names', '_controller' => 'App\\Controller\\CentreController::centresValenciaNames'], null, null, null, false, false, null]],
        '/anyadir_centro_IES_MAR' => [[['_route' => 'anyadir_centro_IES_MAR', '_controller' => 'App\\Controller\\CentreController::anyadirCentro'], null, null, null, false, false, null]],
        '/eliminar_centro_IES_MAR' => [[['_route' => 'eliminar_centro_IES_MAR', '_controller' => 'App\\Controller\\CentreController::eliminarCentro'], null, null, null, false, false, null]],
        '/cambiar_tel' => [[['_route' => 'cambiar_tel', '_controller' => 'App\\Controller\\CentreController::cambiarTel'], null, null, null, false, false, null]],
        '/nombre_codigo_centre' => [[['_route' => 'nombre_codigo_centre', '_controller' => 'App\\Controller\\CicleController::nomAndCodeCicle'], null, null, null, false, false, null]],
        '/id_18' => [[['_route' => 'id_18', '_controller' => 'App\\Controller\\CentreController::id_18'], null, null, null, false, false, null]],
        '/centros_dam' => [[['_route' => 'centros_dam', '_controller' => 'App\\Controller\\CentreController::centrosConDam'], null, null, null, false, false, null]],
        '/insert_centre' => [[['_route' => 'insert_centre_app', '_controller' => 'App\\Controller\\CentreController::newCentre'], null, null, null, false, false, null]],
        '/cicles' => [[['_route' => 'select_cicle_app', '_controller' => 'App\\Controller\\CicleController::cicle'], null, null, null, false, false, null]],
        '/cicle' => [[['_route' => 'select_one_cicle_app', '_controller' => 'App\\Controller\\CicleController::getOneCicle'], null, null, null, false, false, null]],
        '/centre_cicle' => [[['_route' => 'app_centre_cicle', '_controller' => 'App\\Controller\\CentreController::addCicleCentre'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_(?'
                    .'|error/(\\d+)(?:\\.([^/]++))?(*:38)'
                    .'|wdt/([^/]++)(*:57)'
                    .'|profiler/([^/]++)(?'
                        .'|/(?'
                            .'|search/results(*:102)'
                            .'|router(*:116)'
                            .'|exception(?'
                                .'|(*:136)'
                                .'|\\.css(*:149)'
                            .')'
                        .')'
                        .'|(*:159)'
                    .')'
                .')'
                .'|/centre/([^/]++)(*:185)'
            .')/?$}sD',
    ],
    [ // $dynamicRoutes
        38 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        57 => [[['_route' => '_wdt', '_controller' => 'web_profiler.controller.profiler::toolbarAction'], ['token'], null, null, false, true, null]],
        102 => [[['_route' => '_profiler_search_results', '_controller' => 'web_profiler.controller.profiler::searchResultsAction'], ['token'], null, null, false, false, null]],
        116 => [[['_route' => '_profiler_router', '_controller' => 'web_profiler.controller.router::panelAction'], ['token'], null, null, false, false, null]],
        136 => [[['_route' => '_profiler_exception', '_controller' => 'web_profiler.controller.exception_panel::body'], ['token'], null, null, false, false, null]],
        149 => [[['_route' => '_profiler_exception_css', '_controller' => 'web_profiler.controller.exception_panel::stylesheet'], ['token'], null, null, false, false, null]],
        159 => [[['_route' => '_profiler', '_controller' => 'web_profiler.controller.profiler::panelAction'], ['token'], null, null, false, true, null]],
        185 => [
            [['_route' => 'select_one_centre_app', '_controller' => 'App\\Controller\\CentreController::getOneCentre'], ['centre_id'], null, null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
