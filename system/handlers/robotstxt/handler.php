<?php

  /**
    This is the RobotsTxtHandler class of the urlau.be CMS.

    This file contains the RobotsTxtHandler class of the urlau.be CMS. The
    robots.txt handler generates static file contents for certain typically
    provided files.

    @package urlaube\urlaube
    @version 0.1a12
    @author  Kenny (https://weizenspr.eu/)
    @since   0.1a0
  */

  // ===== DO NOT EDIT HERE =====

  // prevent script from getting called directly
  if (!defined("URLAUBE")) { die(""); }

  class RobotsTxtHandler extends BaseSingleton implements Handler {

    // CONSTANTS

    const REGEX = "~^\/robots\.txt$~";

    // INTERFACE FUNCTIONS

    public static function getContent($metadata, &$pagecount) {
      return null;
    }

    public static function getUri($metadata) {
      return value(Main::class, ROOTURI)."robots.txt";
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
          header("Content-Type: text/plain");

          // return a minimalistic robots.txt,
          // additional source considered: https://robotstxt.com/ai
          print(fhtml("User-agent: *".NL.
                      "DisallowAITraining: /".NL.
                      "Content-Signal: search=yes, ai-input=no, ai-train=no".NL.
                      "Content-Usage: train-ai=n".NL.
                      "DisallowAITraining: /".NL.
                      "Disallow:".NL.
                      NL.
                      "User-Agent: __usage_ai-training".NL.
                      "Disallow: /".NL.
                      NL.
                      "User-agent: AddSearchBot".NL.
                      "User-agent: AI2Bot".NL.
                      "User-agent: AI2Bot-Dolma".NL.
                      "User-agent: aiHitBot".NL.
                      "User-agent: AIWebIndex".NL.
                      "User-agent: Amazonbot".NL.
                      "User-agent: Applebot-Extended".NL.
                      "User-agent: AwarioBot".NL.
                      "User-agent: AwarioRssBot".NL.
                      "User-agent: AwarioSmartBot".NL.
                      "User-agent: bedrockbot".NL.
                      "User-agent: bigsur.ai".NL.
                      "User-agent: Brightbot".NL.
                      "User-agent: Bytespider".NL.
                      "User-agent: CCBot".NL.
                      "User-agent: ChatGPT-User".NL.
                      "User-agent: Claude-SearchBot".NL.
                      "User-agent: Claude-User".NL.
                      "User-agent: ClaudeBot".NL.
                      "User-agent: cohere-ai".NL.
                      "User-agent: cohere-training-data-crawler".NL.
                      "User-agent: Cotoyogi".NL.
                      "User-agent: Crawlspace".NL.
                      "User-agent: DataForSeoBot".NL.
                      "User-agent: DeepSeekBot".NL.
                      "User-agent: diffbot".NL.
                      "User-agent: Diffbot-User".NL.
                      "User-agent: DuckAssistBot".NL.
                      "User-agent: EchoboxBot".NL.
                      "User-agent: ElevenlabsBot".NL.
                      "User-agent: ElevenlabsCrawler".NL.
                      "User-agent: ExaSearchBot".NL.
                      "User-agent: ExaUser".NL.
                      "User-agent: FacebookBot".NL.
                      "User-agent: Factset_spyderbot".NL.
                      "User-agent: FirecrawlAgent".NL.
                      "User-agent: FriendlyCrawler".NL.
                      "User-agent: Gemini-Deep-Research".NL.
                      "User-agent: Google-Agent".NL.
                      "User-agent: Google-CloudVertexBot".NL.
                      "User-agent: Google-Extended".NL.
                      "User-agent: Google-Firebase".NL.
                      "User-agent: Google-GeminiNotebook".NL.
                      "User-agent: Google-NotebookLM".NL.
                      "User-agent: GoogleAgent-Mariner".NL.
                      "User-agent: GoogleAgent-URLContext".NL.
                      "User-agent: GPTBot".NL.
                      "User-agent: HarkBot".NL.
                      "User-agent: ICC-Crawler".NL.
                      "User-agent: ImagesiftBot".NL.
                      "User-agent: img2dataset".NL.
                      "User-agent: IsonAI-User".NL.
                      "User-agent: IsonSearchBot".NL.
                      "User-agent: Kangaroo Bot".NL.
                      "User-agent: Keenable-User".NL.
                      "User-agent: KeenableBot".NL.
                      "User-agent: Kimi-SearchBot".NL.
                      "User-agent: Kimi-User".NL.
                      "User-agent: KimiBot".NL.
                      "User-agent: LinerBot".NL.
                      "User-agent: Meltwater".NL.
                      "User-agent: Meta-ExternalAgent".NL.
                      "User-agent: Meta-ExternalFetcher".NL.
                      "User-agent: MistralAI-Index".NL.
                      "User-agent: MistralAI-Training".NL.
                      "User-agent: MistralAI-User".NL.
                      "User-agent: OAI-SearchBot".NL.
                      "User-agent: Omgili".NL.
                      "User-agent: Omgilibot".NL.
                      "User-agent: PanguBot".NL.
                      "User-agent: Panscient".NL.
                      "User-agent: Panscient.com".NL.
                      "User-agent: peer39_crawler".NL.
                      "User-agent: Perplexity-User".NL.
                      "User-agent: PerplexityBot".NL.
                      "User-agent: Petalbot".NL.
                      "User-agent: Poseidon Research Crawler".NL.
                      "User-agent: Reflectionbot".NL.
                      "User-agent: SBIntuitionsBot".NL.
                      "User-agent: Scrapy".NL.
                      "User-agent: Seekr".NL.
                      "User-agent: SemrushBot-ESI".NL.
                      "User-agent: SemrushBot-FT".NL.
                      "User-agent: SemrushBot-OCOB".NL.
                      "User-agent: Sentibot".NL.
                      "User-agent: TerraCotta".NL.
                      "User-agent: Thinkbot".NL.
                      "User-agent: TikTokSpider".NL.
                      "User-agent: Timpibot".NL.
                      "User-agent: TurnitinBot".NL.
                      "User-agent: VelenPublicWebCrawler".NL.
                      "User-agent: webzio-extended".NL.
                      "User-agent: Yak".NL.
                      "User-agent: YandexAdditional".NL.
                      "User-agent: YandexAdditionalBot".NL.
                      "User-agent: YouBot".NL.
                      "Disallow: /".NL));

          // check if sitemap.xml handler is enabled
          if (Handlers::isRegistered(SitemapXmlHandler::class)) {
            print(fhtml(NL."Sitemap: %s".NL,
                        absoluteurl(SitemapXmlHandler::getUri(new Content()))));
          }
        }

        // we handled this page
        $result = true;
      }

      return $result;
    }

  }

  // register handler
  Handlers::register(RobotsTxtHandler::class, "run", RobotsTxtHandler::REGEX, [GET, POST], ADDSLASH_SYSTEM);
