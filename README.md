Backuper is used for coping source files to target places - making backups.

Now there are only local file system points are supported.

### Core components

* `BackupPoint` - representing one place to copy from or to. Actually its just URI.
* `BackupUnit` - one logic unit of coping. Consists of onse source `BackupPoint` and many target `BackupPoint`
* `BackupPointHandlerInterface` - handler is used to know how to manipulate with data in certain `BackupPoint`. For example now there are `FileBackupPoint` and `FileBackupPointHandler`. So this handler knows that to copy file it's need to call just php `copy()`. So in future there may be `GoogleDriveBackupPoint` and `GoogleDriveBackupPointHandler`. It knows that to copy from Google drive `Backuper` must download file at first via HTTP.
* `point_handlers.php` - is the mapping of `BackupPoint` to its handler

### Code examples

```php
use Constpb\Backuper\BackupPoint\GoogleDriveBackupPoint;

$sourcePoint = new FileBackupPoint('path/to/source');

$target1 = new FileBackupPoint('path/to/target1');

// Configuring GoogleDriveBackupPoint for oAuth
$this->client = new Google\Client();


$this->client->setAuthConfig('path/to/google_client_secret.json');
$this->client->addScope(Drive::DRIVE);
$saved = json_decode(file_get_contents('path/to/google_access_token.json'), true); // to get access token call get_google_token.php -> open given link -> choose google account and grant access -> copy `code` param from page url and paste
$token = $this->client->fetchAccessTokenWithRefreshToken($saved['refresh_token']);
if (isset($token['error'])) {
    exit('Ошибка авторизации: ' . $token['error'] . "\n");
}
$this->client->setAccessToken($token);
$target2 = new GoogleDriveBackupPoint('path/to/target2', $client);

$unit = new BackupUnit('file-unit', $sourcePoint, [$target1, $target2]);

$backuper = new Backuper(
    [$unit], 
    new UnitPreprocessor(new BackupPointsMapper()),
    new Worker(new Copier())
);

$backuper->backup();

/**
 * So sourcePoint will be copied to target1 and target2 places - backuped.
 */
```