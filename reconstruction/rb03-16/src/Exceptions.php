<?php
declare(strict_types=1);

namespace Simkama\Security;

use RuntimeException;

final class AuthenticationDenied extends RuntimeException {}
final class CsrfRejected extends RuntimeException {}
final class AuthorizationDenied extends RuntimeException {}
