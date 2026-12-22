<?php

declare(strict_types=1);

namespace Drupal\Tests\gin_login\Functional;

use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\TestFileCreationTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the Gin Login settings form.
 *
 * @group gin_login
 */
#[Group('gin_login')]
#[RunTestsInSeparateProcesses]
final class SettingsFormTest extends BrowserTestBase {

  use TestFileCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['gin_login', 'file'];

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'stark';

  /**
   * Tests that an uploaded logo is saved and stored in the settings.
   */
  public function testLogoUpload(): void {
    $this->drupalLogin($this->drupalCreateUser(['administer site configuration']));

    $image = $this->getTestFiles('image')[0];
    $this->drupalGet('admin/config/system/configuration/gin-login');
    $this->submitForm([
      'default_logo' => FALSE,
      'files[logo_upload]' => \Drupal::service('file_system')->realpath($image->uri),
    ], 'Save configuration');
    $this->assertSession()->statusMessageContains('The configuration options have been saved.', 'status');

    $logo = $this->config('gin_login.settings')->get('logo');
    $this->assertFalse((bool) $logo['use_default']);
    // The form copies the upload into the default files directory.
    $this->assertStringStartsWith('public://', $logo['path']);
    $this->assertFileEquals($image->uri, $logo['path']);
  }

}
