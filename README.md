# php-listmonk

A PHP client for selected parts of the [listmonk API](https://listmonk.app/docs/apis/apis/).
Use it to work with subscribers, mailing lists and campaigns, or to send
transactional emails using templates stored in listmonk.

## Installation

Requires PHP 8.4 or later in the PHP 8 series.

```sh
composer require althaus/php-listmonk
```

## Send a transactional email

Create a transactional template in listmonk and note its numeric ID.
The example uses template `42` and an existing subscriber. Replace both
with values from your instance.

Set `LISTMONK_API_USER` and `LISTMONK_API_TOKEN` in your environment.
The client uses HTTP Basic authentication, with the API token passed as
`password`. Include `/api` in the base URL and omit the trailing slash.
The client appends `/tx` when sending a message.

```php
<?php

use Althaus\Listmonk\ListmonkPHP;
use Althaus\Listmonk\Models\TransactionalMessageModel;

require __DIR__ . '/vendor/autoload.php';

$username = getenv('LISTMONK_API_USER');
$token = getenv('LISTMONK_API_TOKEN');

if (!$username || !$token) {
    throw new RuntimeException('Missing listmonk API credentials.');
}

$listmonk = new ListmonkPHP('https://news.example.com/api', [
    'username' => $username,
    'password' => $token,
]);

$message = (new TransactionalMessageModel(42))
    ->setSubscriberEmail('alex@example.com')
    ->setData(['order_id' => 'A-1042']);

$accepted = $listmonk->getTransactionalMessageApi()
    ->sendTransactionalMessage($message);

if (!$accepted) {
    throw new RuntimeException('listmonk did not confirm the request.');
}
```

Use `{{ .Tx.Data.order_id }}` in the template to display `A-1042`.
If you already know the subscriber's numeric ID, use `setSubscriberId(123)`
instead of `setSubscriberEmail()`.

A successful request confirms that listmonk accepted the message.
Delivery happens separately. HTTP and network errors can raise exceptions.

## API coverage

The client exposes four entry points. Follow the links for the methods
available in each one.

- [Subscribers](src/API/ListmonkSubscriberApi.php) — `getSubscribersApi()`
- [Mailing lists](src/API/ListmonkListsApi.php) — `getListsApi()`
- [Campaigns](src/API/ListmonkCampaignsApi.php) — `getCampaignsApi()`
- [Transactional email](src/API/ListmonkTransactionalMessageApi.php) — `getTransactionalMessageApi()`

## Credits

Matthias Althaus maintains this independent fork of
[junisan/php-listmonk](https://github.com/junisan/php-listmonk),
originally developed by Juan Nicolás in 2023.

## License

[MIT](LICENSE)
