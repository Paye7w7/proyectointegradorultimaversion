<?php
// Rutas para Promociones
$routes['/admin/promociones'] = 'PromocionController@index';
$routes['/admin/promociones/create'] = 'PromocionController@create';
$routes['/admin/promociones/store'] = 'PromocionController@store';
$routes['/admin/promociones/edit/(\d+)'] = 'PromocionController@edit@$1';
$routes['/admin/promociones/update/(\d+)'] = 'PromocionController@update@$1';
$routes['/admin/promociones/delete/(\d+)'] = 'PromocionController@delete@$1';
$routes['/admin/promociones/restore/(\d+)'] = 'PromocionController@restore@$1';
$routes['/admin/promociones/show/(\d+)'] = 'PromocionController@show@$1';
?>