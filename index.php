<?php

declare(strict_types=1);

/**
  *
  * Speiseplan-App - ein einfaches und leichtes PHP Speiseplan-Management System auf Basis von PHP und SQLite
  * Dashboard / Startseite nach dem Login
  *
  * @author Thomas Boettcher @ztatement (github[at]ztatement[dot]com)
  * @copyright (c) 2026 ztatement
  *
  * @version 1.2.0.2026.05.29
  * @file $Id: index.php $
  * @created $Id: 1 Donnerstag, 21. Mai 2026, 07:54:10 Uhr GMT+0200Z ztatement $
  *
  * @repository https://github.com/ztatement/Speiseplan-App
  * @license MIT (https://opensource.org/license/MIT)
  *
  * @link https://speiseplan.demo-seite.com/
  */

  define('APP_RUNNING', true);

  // Konfiguration und Konstanten (BASE_PATH) zuerst laden
  $config = require_once __DIR__ . '/app/config.php';

  // Autoloader registrieren
  spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = BASE_PATH . 'app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
      return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
      require_once $file;
    }
  });

  // PHP-Fehlerbehandlung initialisieren (schreibt in .logs/php_errors.log)
  \App\Core\ErrorHandler::init();

  use App\Controllers\PlanController;
  use App\Controllers\AdminController;
  use App\Controllers\AuthController;
  use App\Controllers\ErrorController;

  $action = $_GET['action'] ?? '';

  // Falls die Action leer ist (Aufruf des Root-Verzeichnisses), 
  // leiten wir explizit auf die 'plan' Route weiter.
  if (empty($action)) {
    header("Location: " . BASE_URL . "plan");
    exit;
  }

  try {
    switch ($action) {

      // Öffentliche Startseite (nur Anzeige)
      case 'plan':
        (new PlanController())->index();
        break;

      // Speichern eines Wochenplans
      case 'save':
        (new PlanController())->save();
        break;

      // Druckansicht
      case 'print':
        (new PlanController())->print();
        break;

      // Einkaufsliste
      case 'shoppingList':
        (new PlanController())->shoppingList();
        break;

      // Rechtliche Seiten
      case 'impressum':
        (new PlanController())->impressum();
        break;

      case 'datenschutz':
        (new PlanController())->datenschutz();
        break;

      // Admin-Dashboard
      case 'admin':
        (new AdminController())->dashboard();
        break;

      // Admin: Formular zur Eingabe
      case 'form':
        (new AdminController())->form();
        break;

      // Admin: Eintrag bearbeiten
      case 'edit':
        (new AdminController())->edit();
        break;

      // Admin: Eintrag löschen
      case 'delete':
        (new AdminController())->delete();
        break;

      // Admin: Kalenderansicht (FullCalendar)
      case 'calendar':
        (new AdminController())->calendar();
        break;

      // Admin: Eintrag speichern (aus Formular)
      case 'saveEntry':
        (new AdminController())->saveEntry();
        break;

      case 'komponenten':
        (new AdminController())->komponenten();
        break;

      case 'massUpdateKomponenten':
        (new AdminController())->massUpdateKomponenten();
        break;

      case 'rezepte':
        (new AdminController())->rezepte();
        break;

      case 'saveRecipe':
        (new AdminController())->saveRecipe();
        break;

      case 'umrechnungen':
        (new AdminController())->umrechnungen();
        break;

      case 'saveUmrechnung':
        (new AdminController())->saveUmrechnung();
        break;

      case 'deleteUmrechnung':
        (new AdminController())->deleteUmrechnung();
        break;

      case 'saveKomponente':
        (new AdminController())->saveKomponente();
        break;

      case 'deleteKomponente':
        (new AdminController())->deleteKomponente();
        break;

      case 'settings':
        (new AdminController())->settings();
        break;

      case 'clearHolidayCache':
        (new AdminController())->clearHolidayCache();
        break;

      case 'legal':
        (new AdminController())->legal();
        break;

      case 'saveLegal':
        (new AdminController())->saveLegal();
        break;

      case 'importKomponenten':
        (new AdminController())->importFromPlan();
        break;

      case 'statistics':
        (new AdminController())->statistics();
        break;

      case 'users':
        (new AdminController())->users();
        break;

      case 'saveUser':
        (new AdminController())->saveUser();
        break;

      case 'deleteUser':
        (new AdminController())->deleteUser();
        break;

      case 'zusatzstoffe':
        (new AdminController())->zusatzstoffe();
        break;

      case 'saveZusatzstoff':
        (new AdminController())->saveZusatzstoff();
        break;

      case 'deleteZusatzstoff':
        (new AdminController())->deleteZusatzstoff();
        break;

      case 'logs':
        (new AdminController())->viewLogs();
        break;

      case 'clearLog':
        (new AdminController())->clearLog();
        break;

      case 'downloadBackup':
        (new AdminController())->downloadBackup();
        break;

      case 'manualBackup':
        (new AdminController())->manualBackup();
        break;

      case 'restoreBackup':
        (new AdminController())->restoreBackup();
        break;

      case 'deleteBackup':
        (new AdminController())->deleteBackup();
        break;

      case 'allergens':
        (new AdminController())->allergens();
        break;

      case 'saveAllergen':
        (new AdminController())->saveAllergen();
        break;

      case 'deleteAllergen':
        (new AdminController())->deleteAllergen();
        break;

      // Autocomplete Routen
      case 'searchDishes':
        (new AdminController())->searchDishesAjax();
        break;

      case 'getDishDetails':
        (new AdminController())->getDishDetailsAjax();
        break;

      // AJAX Speichern aus dem Kalender
      case 'saveAjax':
        (new AdminController())->saveAjax();
        break;

      // AJAX Löschen aus dem Kalender
      case 'deleteAjax':
        (new AdminController())->deleteAjax();
        break;

      case 'getRecipeDetails':
        (new AdminController())->getRecipeDetailsAjax();
        break;

      case 'printRecipe':
        (new AdminController())->printRecipe();
        break;

      case 'logJsError':
        (new AdminController())->logJsErrorAjax();
        break;

      case 'login':
        (new AuthController())->login();
        break;

      case 'logout':
        (new AuthController())->logout();
        break;

      default:
        (new ErrorController())->notFound();
    }
  } catch (\Throwable $e) {
    (new ErrorController())->serverError($e);
  }
