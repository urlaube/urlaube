<?php

  /**
    This is the TdmRepJsonHandler class of the urlau.be CMS.

    This file contains the TdmRepJsonHandler class of the urlau.be CMS. The
    tdmrep.json handler generates static file contents for certain typically
    provided files.

    @package urlaube\urlaube
    @version 0.1a12
    @author  Kenny (https://weizenspr.eu/)
    @since   0.1a13
  */

  // ===== DO NOT EDIT HERE =====

  // prevent script from getting called directly
  if (!defined("URLAUBE")) { die(""); }

  class TdmRepJsonHandler extends BaseSingleton implements Handler {

    // CONSTANTS

    const REGEX = "~^\/\.well-known\/tdmrep\.json$~";

    // INTERFACE FUNCTIONS

    public static function getContent($metadata, &$pagecount) {
      return null;
    }

    public static function getUri($metadata) {
      return value(Main::class, ROOTURI).".well-known/tdmrep.json";
    }

    public static function parseUri($uri) {
      $result = null;

      $metadata = preparecontent(parseuri($uri, static::REGEX));
      if ($metadata instanceof Content) {
        $result = $metadata;
      }

      return $result;
    }

    // RUNTIME FUNCTIONS

    public static function run() {
      $result = false;

      $metadata = static::parseUri(relativeuri());
      if (null !== $metadata) {
        // check if the URI is correct
        $fixed = static::getUri($metadata);
        if (0 !== strcmp(value(Main::class, URI), $fixed)) {
          relocate($fixed.querystring(), false, true);
        } else {
          // set the content type
          header("Content-Type: application/json");

          // return a minimalistic tdmrep.json,
          print(fhtml("[".NL.
                      "  {".NL.
                      "    \"location\" : \"/\",".NL.
                      "    \"tdm-reservation\" : 1".NL.
                      "  }".NL.
                      "]".NL));
        }

        // we handled this page
        $result = true;
      }

      return $result;
    }

  }

  // register handler
  Handlers::register(TdmRepJsonHandler::class, "run", TdmRepJsonHandler::REGEX, [GET, POST], ADDSLASH_SYSTEM);
