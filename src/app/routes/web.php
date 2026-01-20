<?php
function web($router)
{
    $router->get('/','VisiteurController@login_view' , 'visiteur');
    $router->post('/','VisiteurController@login_logick' , 'visiteur');
    $router->get('/error','VisiteurController@error' , 'visiteur');


    $router->get('/','AdminController@index' , 'admin');
    $router->get('/logout' , 'VisiteurController@logout' , 'admin');
    $router->get('/manage_classes','AdminController@manage_classes' , 'admin');
}
