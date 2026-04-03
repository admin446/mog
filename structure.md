.
├── ai-instructions-zh.md
├── app
│   ├── Actions
│   │   ├── Admin
│   │   │   ├── CreateLevelAction.php
│   │   │   ├── CreateRoleAction.php
│   │   │   ├── DeleteLevelAction.php
│   │   │   ├── DeleteRoleAction.php
│   │   │   ├── DeleteUserAction.php
│   │   │   ├── SyncUserRolesAction.php
│   │   │   ├── ToggleUserStatusAction.php
│   │   │   ├── UpdateLevelAction.php
│   │   │   └── UpdateRoleAction.php
│   │   ├── Auth
│   │   │   ├── LoginUserAction.php
│   │   │   └── RegisterUserAction.php
│   │   ├── Point
│   │   │   ├── GenerateSerialCodesAction.php
│   │   │   ├── ModifyWalletBalanceAction.php
│   │   │   └── RedeemSerialCodeAction.php
│   │   ├── Repair
│   │   │   ├── CreateRepairRequestAction.php
│   │   │   └── UpdateRepairStatusAction.php
│   │   ├── Signage
│   │   │   ├── CreateDeviceGroupAction.php
│   │   │   ├── CreateLayoutAction.php
│   │   │   ├── CreateMediaDirectoryAction.php
│   │   │   ├── DeleteDeviceGroupAction.php
│   │   │   ├── DeleteMediaAction.php
│   │   │   ├── GetMediaDirectoryStructureAction.php
│   │   │   ├── PairDeviceAction.php
│   │   │   ├── RenameMediaAction.php
│   │   │   ├── ScanMultimediaAction.php
│   │   │   ├── UpdateDeviceAction.php
│   │   │   ├── UpdateDeviceGroupAction.php
│   │   │   ├── UpdateLayoutAction.php
│   │   │   └── UploadMediaFileAction.php
│   │   ├── Store
│   │   │   ├── CreateStoreAction.php
│   │   │   ├── DeleteStoreAction.php
│   │   │   └── UpdateStoreAction.php
│   │   ├── User
│   │   │   ├── ManageTwoFactorAction.php
│   │   │   ├── TwoFactorController.php
│   │   │   └── UpdateProfileAction.php
│   │   └── UserCard
│   │       ├── BindCardAction.php
│   │       └── DeleteCardAction.php
│   ├── Http
│   │   └── Controllers
│   │       ├── Admin
│   │       │   ├── LevelController.php
│   │       │   ├── PointSerialCodeController.php
│   │       │   ├── RepairRequestController.php
│   │       │   ├── RoleController.php
│   │       │   ├── Signage
│   │       │   ├── StoreController.php
│   │       │   └── UserController.php
│   │       ├── Auth
│   │       │   └── AuthController.php
│   │       ├── Controller.php
│   │       └── User
│   │           ├── CardController.php
│   │           ├── HomeController.php
│   │           ├── PointController.php
│   │           ├── ProfileController.php
│   │           ├── RepairController.php
│   │           └── TwoFactorController.php
│   ├── Jobs
│   │   └── ProcessMediaJob.php
│   ├── Models
│   │   ├── DeviceGroup.php
│   │   ├── Device.php
│   │   ├── Level.php
│   │   ├── PointLog.php
│   │   ├── PointSerialCode.php
│   │   ├── RepairRequest.php
│   │   ├── SignageLayout.php
│   │   ├── SocialAccount.php
│   │   ├── Store.php
│   │   ├── UserCard.php
│   │   ├── User.php
│   │   └── Wallet.php
│   ├── Providers
│   │   └── AppServiceProvider.php
│   └── Services
│       ├── AimeConverter.php
│       └── CardDecryptorService.php
├── ARCHITECTURE.md
├── artisan
├── bootstrap
│   ├── app.php
│   ├── cache
│   │   ├── .gitignore
│   │   ├── packages.php
│   │   └── services.php
│   └── providers.php
├── composer.json
├── composer.lock
├── config
│   ├── app.php
│   ├── auth.php
│   ├── cache.php
│   ├── database.php
│   ├── filesystems.php
│   ├── google2fa.php
│   ├── logging.php
│   ├── mail.php
│   ├── permission.php
│   ├── queue.php
│   ├── services.php
│   └── session.php
├── database
│   ├── database.sqlite
│   ├── factories
│   │   └── UserFactory.php
│   ├── .gitignore
│   ├── migrations
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_03_29_054114_create_levels_table.php
│   │   ├── 2026_03_29_054238_create_social_accounts_table.php
│   │   ├── 2026_03_29_054400_create_permission_tables.php
│   │   ├── 2026_03_29_075935_create_repair_requests_table.php
│   │   ├── 2026_03_29_075935_create_stores_table.php
│   │   ├── 2026_03_29_090656_create_point_logs_table.php
│   │   ├── 2026_03_29_090656_create_wallets_table.php
│   │   ├── 2026_03_29_090657_create_point_serial_codes_table.php
│   │   ├── 2026_03_29_104532_add_profile_fields_to_users_table.php
│   │   ├── 2026_03_29_105658_add_phone_verified_at_to_users_table.php
│   │   ├── 2026_03_29_154651_create_user_cards_table.php
│   │   ├── 2026_04_02_140351_create_signage_layouts_table.php
│   │   ├── 2026_04_02_140407_create_device_groups_table.php
│   │   └── 2026_04_02_140418_create_devices_table.php
│   └── seeders
│       ├── AdminUserSeeder.php
│       ├── DatabaseSeeder.php
│       └── RoleAndPermissionSeeder.php
├── .editorconfig
├── .env
├── .env.example
├── .gitattributes
├── .gitignore
├── _ide_helper_models.php
├── _ide_helper.php
├── package.json
├── package-lock.json
├── phpunit.xml
├── public
│   ├── build
│   │   ├── assets
│   │   │   ├── app-CEtEkCs1.css
│   │   │   ├── app-D7ZuznyT.js
│   │   │   ├── app-lRpgEBof.css
│   │   │   ├── tabler-icons-BJo9LE_l.woff
│   │   │   ├── tabler-icons-BXBbaLXc.woff2
│   │   │   └── tabler-icons-Ch1I3Ab1.ttf
│   │   └── manifest.json
│   ├── favicon.ico
│   ├── .htaccess
│   ├── index.php
│   ├── robots.txt
│   └── storage -> /var/www/mog/storage/app/public
├── README.md
├── resources
│   ├── css
│   │   └── app.css
│   ├── js
│   │   ├── app.js
│   │   └── bootstrap.js
│   └── views
│       ├── admin
│       │   ├── levels
│       │   │   ├── create.blade.php
│       │   │   ├── edit.blade.php
│       │   │   └── index.blade.php
│       │   ├── points
│       │   │   └── serial-codes
│       │   ├── repairs
│       │   │   ├── index.blade.php
│       │   │   └── show.blade.php
│       │   ├── roles
│       │   │   ├── create.blade.php
│       │   │   ├── edit.blade.php
│       │   │   └── index.blade.php
│       │   ├── signage
│       │   │   ├── devices
│       │   │   ├── groups
│       │   │   └── layouts
│       │   ├── stores
│       │   │   ├── create.blade.php
│       │   │   ├── edit.blade.php
│       │   │   └── index.blade.php
│       │   └── users
│       │       ├── edit.blade.php
│       │       └── index.blade.php
│       ├── auth
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── layouts
│       │   ├── app.blade.php
│       │   ├── auth.blade.php
│       │   └── partials
│       │       ├── alerts.blade.php
│       │       ├── footer.blade.php
│       │       ├── header.blade.php
│       │       └── sidebar.blade.php
│       ├── profile
│       │   └── edit.blade.php
│       ├── user
│       │   ├── cards
│       │   │   ├── create_advanced.blade.php
│       │   │   ├── create_manual.blade.php
│       │   │   └── index.blade.php
│       │   ├── points
│       │   │   └── redeem.blade.php
│       │   └── repairs
│       │       ├── create.blade.php
│       │       └── index.blade.php
│       └── welcome.blade.php
├── routes
│   ├── console.php
│   └── web.php
├── storage
│   ├── app
│   │   ├── .gitignore
│   │   ├── private
│   │   │   └── .gitignore
│   │   └── public
│   │       ├── avatars
│   │       │   ├── avatar_69c8d192be6b6.webp
│   │       │   ├── avatar_69c9237f5d1a5.webp
│   │       │   └── avatar_69c92bbeeb411.webp
│   │       ├── .gitignore
│   │       ├── repairs
│   │       │   ├── repair_69c8eae721e23.webp
│   │       │   ├── repair_69c9236a80d48.webp
│   │       │   ├── repair_69c923a7997c1.webp
│   │       │   ├── repair_69c92b47c66c2.webp
│   │       │   └── repair_69c92c1a16fa2.webp
│   │       ├── signage
│   │       └── stores
│   │           ├── store_69c8e36dd4c3b.webp
│   │           ├── store_69c8e78949f30.webp
│   │           └── store_69c8e99666605.webp
│   └── logs
│       ├── .gitignore
│       └── laravel.log
├── structure.md
├── structure.txt
├── tests
│   ├── Feature
│   │   └── ExampleTest.php
│   ├── TestCase.php
│   └── Unit
│       └── ExampleTest.php
└── vite.config.js

68 directories, 190 files
