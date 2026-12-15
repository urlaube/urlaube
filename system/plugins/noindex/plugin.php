<?php

  /**
    This is the NoIndexPlugin class of the urlau.be CMS.

    This file contains the NoIndexPlugin class of the urlau.be CMS. This plugin
    sends `X-Robots-Tag: noindex` HTTP headers for archives and search result pages.

    @package urlaube\urlaube
    @version 0.1a12
    @author  Kenny (https://weizenspr.eu/)
    @since   0.1a13
  */

  // ===== DO NOT EDIT HERE =====

  // prevent script from getting called directly
  if (!defined("URLAUBE")) { die(""); }

  class NoIndexPlugin extends BaseSingleton implements Plugin {

    // CONSTANTS

    const SOURCES = [AddSlashHandler::class,
                     ArchiveHandler::class,
                     AuthorHandler::class,
                     CategoryHandler::class,
                     ErrorHandler::class,
                     FaviconIcoHandler::class,
                     FixUrlHandler::class,
                     IndexPhpHandler::class,
                     RobotsTxtHandler::class,
                     SearchHandler::class,
                     SitemapXmlHandler::class,
                     TdmRepJsonHandler::class];

    // RUNTIME FUNCTIONS

    public static function run($content) {
      $result = $content;

      // check if the active handler should return a noindex header
      if (in_array(Handlers::getActive(), self::SOURCES, true)) {
        $proceed = true;

        // check if the archive handler is currently active
        if (ArchiveHandler::class === Handlers::getActive()) {
          $metadata = value(Main::class, METADATA);

          // we want to ensure that a blog start page gets indexed normally
          $proceed = ((null !== value($metadata, ArchiveHandler::DAY)) ||
                      (null !== value($metadata, ArchiveHandler::MONTH)) ||
                      (null !== value($metadata, ArchiveHandler::YEAR)));
        }

        // send the actual header
        if ($proceed) {
          header("X-Robots-Tag: noindex");
        }
      }

      return $result;
    }

  }

  // register plugin
  Plugins::register(NoIndexPlugin::class, "run", FILTER_CONTENT);
