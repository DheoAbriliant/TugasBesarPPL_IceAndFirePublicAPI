<?php

use PHPUnit/Framework/TestCase;

class FileTest extend TestCase {
  
  private $projectFiles = [
    'index.html',
    'character.php',
    'house.php',
  ]

  private $apiFiles = [
    'character.php',
    'house.php',
  ]
  
  public function test_files_exist () { // Test if the project files exist
    foreach ($this->projectFiles as $file) {
      $this->assertFileExists($file, "File {$file} tidak ditemukan");
    }
  }
  
  public function test_files_contain_php_code () { // Test if the project files contain PHP code
    foreach ($this->projectFiles as $file) {
      if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
        $content = file_get_contents($file);
        $this->assertStringContainString('<?php', $content, "File {$file} tidak mengandung PHP");
      }
    }
  }
  
  public function test_files_contain_html_tags () { // Test if the project files contain HTML tags
    foreach ($this->projectFiles as $file) {
      if (pathinfo($file, PATHINFO_EXTENSION) === 'php' or pathinfo($file, PATHINFO_EXTENSION) === 'html') {
        $content = file_get_contents($file);
        $this->assertMatchesRegularExpression(
        '/<html|<head|<body|<nav|<div|<span/i', 
        $content, "File {$file} bukan HTML yang valid");
      }
    }
  }

  public function test_files_connected_to_bootstrap () { // Test if the project files are connected to Bootstrap
    foreach ($this->projectFiles as $file) {
      $content = file_get_contents($file);
      $this->assertMatchesRegularExpression(
      '/<link rel="stylesheet" href="bootstrap.min.css"/i', 
      $content, "File {$file} tidak terhubung ke Bootstrap");
    }
  }

  public function test_files_include_config () { // Test if the project files include config.php
    foreach ($this->apiFiles as $file) {
      $content = file_get_contents($file);
      $this->assertMatchesRegularExpression(
      'include\(["\']config\.php["\']\)', 
      $content, "File {$file} tidak mengandung config.php");
    }
  }

  public function test_json_is_valid () { // Test if the API files are valid JSON
    foreach ($this->apiFiles as $file) {
      $hasil = file_get_contents($file);
      $this->assertJson(
      $hasil, "File {$file} bukan JSON yang valid");
    }
  }

  public function test_url_inside_file_return_200() { // Test if the URLs inside the PHP source files return a 200 status code
    foreach ($this->apiFiles as $file) {

      $content = file_get_contents($file);
        
      $found = preg_match('/https?:\/\/[^\s\'"\)\]>]+/', $content, $matches);
      $this->assertSame(1, $found, "Tidak ditemukan URL pada file {$file}.");

      $url = $matches[0];

      $ch = curl_init($url);
      curl_setopt_array($ch, [
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_NOBODY => false,
          CURLOPT_TIMEOUT => 5,
      ]);
      curl_exec($ch);
      $statusCode = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
      curl_close($ch);

      $this->assertSame(200, $statusCode, "URL {$url} di {$file} mengembalikan status {$statusCode}.");
    }
  }
}

?>