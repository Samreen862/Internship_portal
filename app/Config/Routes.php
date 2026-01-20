<?php

// Student routes
$routes->get('/student/dashboard', 'Student::dashboard');
$routes->get('/student/internships', 'Student::internships');
$routes->get('/student/jobs', 'Student::jobs');
$routes->get('/student/companies', 'Student::companies');
$routes->get('/student/company-details/(:num)', 'Student::companyDetails/$1');
$routes->get('/student/apply/(:alphanum)/(:num)', 'Student::apply/$1/$2');
$routes->post('/student/saveProfile', 'Student::saveProfile');
$routes->get('/student/getProfileJson', 'Student::getProfileJson');

// Company routes
$routes->get('/company/dashboard', 'Company::dashboard');
$routes->post('/company/postOpportunity', 'Company::postOpportunity');
$routes->post('/company/postInternship', 'Company::postInternship');
$routes->post('/company/postJob', 'Company::postJob');
$routes->get('/company/viewApplications', 'Company::viewApplications');
$routes->get('/company/applications', 'Company::viewApplications');
$routes->get('/company/logout', 'Company::logout');

// Job Management Routes
$routes->get('/company/editJob/(:num)', 'Company::editJob/$1');
$routes->post('/company/updateJob/(:num)', 'Company::updateJob/$1');
$routes->post('/company/deleteJob', 'Company::deleteJob');

// Internship Management Routes
$routes->get('/company/editInternship/(:num)', 'Company::editInternship/$1');
$routes->post('/company/updateInternship/(:num)', 'Company::updateInternship/$1');
$routes->post('/company/deleteInternship', 'Company::deleteInternship');

// Application Management Routes
$routes->get('/company/applications', 'Company::viewApplications');
$routes->get('/company/updateApplicationStatus/(:num)/(:alphanum)', 'Company::updateApplicationStatus/$1/$2');
$routes->get('/company/exportApplications', 'Company::exportApplications');
$routes->get('/company/deleteApplication/(:num)', 'Company::deleteApplication/$1');

// Auth routes
$routes->get('/auth/login', 'Auth::login');
$routes->post('/auth/processLogin', 'Auth::processLogin');
$routes->get('/auth/register', 'Auth::register');
$routes->post('/auth/processRegister', 'Auth::processRegister');
$routes->get('/auth/logout', 'Auth::logout');

// Admin routes
$routes->get('/admin/dashboard', 'Admin::dashboard');
$routes->get('/admin/internships', 'Admin::internships');
$routes->get('/admin/jobs', 'Admin::jobs');
$routes->get('/admin/applications', 'Admin::applications');
$routes->get('/admin/companies', 'Admin::companies');
$routes->get('/admin/students', 'Admin::students');
$routes->get('/admin/deleteInternship/(:num)', 'Admin::deleteInternship/$1');
$routes->get('/admin/deleteJob/(:num)', 'Admin::deleteJob/$1');
$routes->get('/admin/deleteApplication/(:num)', 'Admin::deleteApplication/$1');
$routes->get('/admin/deleteCompany/(:num)', 'Admin::deleteCompany/$1');
$routes->get('/admin/deleteStudent/(:num)', 'Admin::deleteStudent/$1');
$routes->get('/admin/logout', 'Admin::logout');

// Admin test route
$routes->get('/admin/test', 'AdminTest::index');
$routes->get('/admin/debug', 'DebugAdminLogin::index');
