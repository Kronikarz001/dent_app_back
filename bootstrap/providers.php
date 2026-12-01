<?php

use App\Providers\Api\AnnouncementServiceProvider;
use App\Providers\Api\AuditServiceProvider;
use App\Providers\Api\AuthServiceProvider;
use App\Providers\Api\CalendarServiceProvider;
use App\Providers\Api\CompanyServiceProvider;
use App\Providers\Api\DentalExaminationServiceProvider;
use App\Providers\Api\DentistServiceProvider;
use App\Providers\Api\DepartmentServiceProvider;
use App\Providers\Api\DictionaryServiceProvider;
use App\Providers\Api\EmployeeScheduleServiceProvider;
use App\Providers\Api\ExportServiceProvider;
use App\Providers\Api\FileServiceProvider;
use App\Providers\Api\JobPositionServiceProvider;
use App\Providers\Api\MaterialServiceProvider;
use App\Providers\Api\MedicineServiceProvider;
use App\Providers\Api\MessageGroupServiceProvider;
use App\Providers\Api\MessageServiceProvider;
use App\Providers\Api\NotificationServiceProvider;
use App\Providers\Api\P1ServiceProvider;
use App\Providers\Api\PatientServiceProvider;
use App\Providers\Api\PermissionGrantServiceProvider;
use App\Providers\Api\PermissionGroupServiceProvider;
use App\Providers\Api\PermissionServiceProvider;
use App\Providers\Api\PhoneNumberServiceProvider;
use App\Providers\Api\PhotoServiceProvider;
use App\Providers\Api\PrescriptionServiceProvider;
use App\Providers\Api\RoleServiceProvider;
use App\Providers\Api\RoomServiceProvider;
use App\Providers\Api\ScheduleRuleServiceProvider;
use App\Providers\Api\SearchServiceProvider;
use App\Providers\Api\StatisticsServiceProvider;
use App\Providers\Api\UserGroupServiceProvider;
use App\Providers\Api\UserServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    AnnouncementServiceProvider::class,
    AuditServiceProvider::class,
    AuthServiceProvider::class,
    CalendarServiceProvider::class,
    CompanyServiceProvider::class,
    DentalExaminationServiceProvider::class,
    DentistServiceProvider::class,
    DepartmentServiceProvider::class,
    DictionaryServiceProvider::class,
    EmployeeScheduleServiceProvider::class,
    ExportServiceProvider::class,
    FileServiceProvider::class,
    JobPositionServiceProvider::class,
    MaterialServiceProvider::class,
    MedicineServiceProvider::class,
    MessageGroupServiceProvider::class,
    MessageServiceProvider::class,
    NotificationServiceProvider::class,
    P1ServiceProvider::class,
    PatientServiceProvider::class,
    PermissionGrantServiceProvider::class,
    PermissionGroupServiceProvider::class,
    PermissionServiceProvider::class,
    PhoneNumberServiceProvider::class,
    PhotoServiceProvider::class,
    PrescriptionServiceProvider::class,
    RoleServiceProvider::class,
    RoomServiceProvider::class,
    ScheduleRuleServiceProvider::class,
    SearchServiceProvider::class,
    StatisticsServiceProvider::class,
    UserGroupServiceProvider::class,
    UserServiceProvider::class,
];
