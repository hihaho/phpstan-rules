<?php declare(strict_types=1);

namespace DG;

/**
 * Stand-in for dg/bypass-finals, which the final-class-mocks preset requires. PHPStan finds it in
 * the test run through the classmap.
 */
final class BypassFinals {}
