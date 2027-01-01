<?php

/* ===== MdPackageResourceType Routes (tb_package_resource_type) ===== */
LtRoute::get('/package-resource-types', 'MdPackageResourceType@TbPackageResourceTypeController@index')->name('package-resource-type.index');
LtRoute::get('/package-resource-types/package/{packageType}', 'MdPackageResourceType@TbPackageResourceTypeController@byPackageType')->name('package-resource-type.package');
LtRoute::post('/package-resource-types', 'MdPackageResourceType@TbPackageResourceTypeController@store')->name('package-resource-type.store');
LtRoute::patch('/package-resource-types/{ltId}', 'MdPackageResourceType@TbPackageResourceTypeController@update')->name('package-resource-type.update');
LtRoute::patch('/package-resource-types/{ltId}/toggle', 'MdPackageResourceType@TbPackageResourceTypeController@toggle')->name('package-resource-type.toggle');
LtRoute::delete('/package-resource-types/{ltId}', 'MdPackageResourceType@TbPackageResourceTypeController@destroy')->name('package-resource-type.delete');
