<?php

require 'vendor/autoload.php';

$s3Key = '';
$s3Secret = '';

$file = 'test.txt';
$contents = 'Hello World!';
$bucket = 'laracasts-testing';

use Aws\S3\S3Client;

$s3 = new S3Client([
    'version' => 'latest',
    'region'  => 'us-east-1',
    'credentials' => [
        'key' => $s3Key,
        'secret' => $s3Secret
    ]
]);

try {
    $s3->putObject([
        'Bucket' => $bucket,
        'Key'    => $file,
        'Body'   => $contents
    ]);
} catch (Aws\S3\Exception\S3Exception $e) {
    echo "There was an error uploading the file.\n";
}
