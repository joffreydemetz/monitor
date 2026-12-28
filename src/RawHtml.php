<?php

declare(strict_types=1);

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Monitor;

/**
 * Markup the caller trusts: inserted in the report as given, where a string
 * is escaped. Never build one from text that comes from the run without
 * passing that text through htmlspecialchars().
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
final readonly class RawHtml
{
    public function __construct(
        public string $html,
    ) {}
}
