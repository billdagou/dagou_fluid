<?php
namespace Dagou\DagouFluid\ViewHelpers\Seo\Canonical;

use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Message\ServerRequestInterface;
use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use TYPO3\CMS\Core\Domain\Page;
use TYPO3\CMS\Core\Domain\Repository\PageRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Utility\RootlineUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\Utility\CanonicalizationUtility;
use TYPO3\CMS\Seo\Event\ModifyUrlForCanonicalTagEvent;
use TYPO3\CMS\Seo\Exception\CanonicalGenerationDisabledException;

/**
 * @see \TYPO3\CMS\Seo\Canonical\CanonicalGenerator
 */
#[Autoconfigure(public: true)]
readonly class CanonicalGenerator {
    /**
     * @param \Psr\EventDispatcher\EventDispatcherInterface $eventDispatcher
     */
    public function __construct(
        private EventDispatcherInterface $eventDispatcher,
    ) {}

    /**
     * @param array $params
     *
     * @return string
     */
    public function generate(array $params): string {
        /** @var \Psr\Http\Message\ServerRequestInterface $request */
        $request = $params['request'];
        $pageRecord = $request->getAttribute('frontend.page.information')->getPageRecord();
        $canonicalGenerationDisabledException = NULL;
        $href = '';

        try {
            $typoScriptConfigArray = $request->getAttribute('frontend.typoscript')->getConfigArray();

            if ($typoScriptConfigArray['disableCanonical'] ?? FALSE) {
                throw new CanonicalGenerationDisabledException('Generation of the canonical tag is disabled via TypoScript "disableCanonical"', 1706104146);
            }
            if ((int)$pageRecord['no_index'] === 1) {
                throw new CanonicalGenerationDisabledException('Generation of the canonical is disabled due to "no_index" being set active in the page properties', 1706104147);
            }

            $href = $this->checkForCanonicalLink($request);
            if ($href === '') {
                $href = $this->checkContentFromPid($request);
            }
            if ($href === '') {
                $href = $this->checkDefaultCanonical($request);
            }
        } catch (CanonicalGenerationDisabledException $canonicalGenerationDisabledException) {
        } finally {
            $href = $this->eventDispatcher->dispatch(
                    new ModifyUrlForCanonicalTagEvent($request, new Page($pageRecord), $href, $canonicalGenerationDisabledException)
                )
                ->getUrl();
        }

        return $href;
    }

    /**
     * @param \Psr\Http\Message\ServerRequestInterface $request
     *
     * @return string
     */
    protected function checkForCanonicalLink(ServerRequestInterface $request): string {
        $typoScriptFrontendController = $request->getAttribute('frontend.controller');
        $pageRecord = $request->getAttribute('frontend.page.information')->getPageRecord();

        $cObj = GeneralUtility::makeInstance(ContentObjectRenderer::class, $typoScriptFrontendController);
        $cObj->setRequest($request);
        $cObj->start($pageRecord, 'pages');

        if (!empty($pageRecord['canonical_link'])) {
            return $cObj->createUrl([
                'parameter' => $pageRecord['canonical_link'],
                'forceAbsoluteUrl' => TRUE,
            ]);
        }

        return '';
    }

    /**
     * @param \Psr\Http\Message\ServerRequestInterface $request
     *
     * @return string
     */
    protected function checkContentFromPid(ServerRequestInterface $request): string {
        $pageInformation = $request->getAttribute('frontend.page.information');
        $id = $pageInformation->getId();
        $contentPid = $pageInformation->getContentFromPid();

        if ($id !== $contentPid) {
            $targetPid = $contentPid;

            if ($targetPid > 0) {
                $pageRepository = GeneralUtility::makeInstance(PageRepository::class);
                $targetPageRecord = $pageRepository->getPage($contentPid, TRUE);

                if (!empty($targetPageRecord['canonical_link'])) {
                    $targetPid = $targetPageRecord['canonical_link'];
                }

                $cObj = GeneralUtility::makeInstance(ContentObjectRenderer::class, $request->getAttribute('frontend.controller'));
                $cObj->setRequest($request);
                $cObj->start($request->getAttribute('frontend.page.information')->getPageRecord(), 'pages');

                return $cObj->createUrl([
                    'parameter' => $targetPid,
                    'forceAbsoluteUrl' => TRUE,
                ]);
            }
        }

        return '';
    }

    /**
     * @param \Psr\Http\Message\ServerRequestInterface $request
     *
     * @return string
     * @throws \Doctrine\DBAL\Exception
     */
    protected function checkDefaultCanonical(ServerRequestInterface $request): string {
        $pageInformation = $request->getAttribute('frontend.page.information');
        $id = $pageInformation->getId();
        $inSiteRoot = $this->isPageWithinSiteRoot($id);

        if (!$inSiteRoot) {
            return '';
        }

        $pageInformation = clone $pageInformation;
        $pageInformation->setMountPoint('');
        $request = $request->withAttribute('frontend.page.information', $pageInformation);

        $cObj = GeneralUtility::makeInstance(ContentObjectRenderer::class, $request->getAttribute('frontend.controller'));
        $cObj->setRequest($request);
        $cObj->start($pageInformation->getPageRecord(), 'pages');

        return $cObj->createUrl([
            'parameter' => $id . ',' . $request->getAttribute('routing')->getPageType(),
            'forceAbsoluteUrl' => TRUE,
            'addQueryString' => TRUE,
            'addQueryString.' => [
                'exclude' => implode(
                    ',',
                    CanonicalizationUtility::getParamsToExcludeForCanonicalizedUrl(
                        $id,
                        (array)$GLOBALS['TYPO3_CONF_VARS']['FE']['additionalCanonicalizedUrlParameters']
                    )
                ),
            ],
        ]);
    }

    /**
     * @param int $id
     *
     * @return bool
     * @throws \Doctrine\DBAL\Exception
     */
    protected function isPageWithinSiteRoot(int $id): bool {
        $rootline = GeneralUtility::makeInstance(RootlineUtility::class, $id)->get();

        foreach ($rootline as $page) {
            if ($page['is_siteroot']) {
                return TRUE;
            }
        }

        return FALSE;
    }
}