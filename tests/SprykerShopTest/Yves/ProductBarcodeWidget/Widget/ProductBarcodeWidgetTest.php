<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShopTest\Yves\ProductBarcodeWidget\Widget;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\BarcodeResponseTransfer;
use Generated\Shared\Transfer\ProductViewTransfer;
use SprykerShop\Yves\ProductBarcodeWidget\Dependency\Client\ProductBarcodeWidgetToProductBarcodeClientInterface;
use SprykerShop\Yves\ProductBarcodeWidget\ProductBarcodeWidgetDependencyProvider;
use SprykerShop\Yves\ProductBarcodeWidget\Widget\ProductBarcodeWidget;
use SprykerShopTest\Yves\ProductBarcodeWidget\ProductBarcodeWidgetYvesTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerShop
 * @group Yves
 * @group ProductBarcodeWidget
 * @group Widget
 * @group ProductBarcodeWidgetTest
 * Add your own group annotations below this line
 */
class ProductBarcodeWidgetTest extends Unit
{
    protected const string SKU = 'sku-barcode-test';

    protected ProductBarcodeWidgetYvesTester $tester;

    public function testWidgetGeneratesBarcodeForSkuString(): void
    {
        // Arrange
        $productBarcodeClientMock = $this->createProductBarcodeClientMock();
        $this->tester->setDependency(ProductBarcodeWidgetDependencyProvider::CLIENT_PRODUCT_BARCODE, $productBarcodeClientMock);

        // Act
        $productBarcodeWidget = new ProductBarcodeWidget(static::SKU);

        // Assert
        $this->assertSame('barcode-code', $productBarcodeWidget->getParameters()['barcodeResponseTransfer']->getCode());
    }

    public function testWidgetGeneratesBarcodeForProductViewTransfer(): void
    {
        // Arrange
        $productBarcodeClientMock = $this->createProductBarcodeClientMock();
        $this->tester->setDependency(ProductBarcodeWidgetDependencyProvider::CLIENT_PRODUCT_BARCODE, $productBarcodeClientMock);

        // Act
        $productBarcodeWidget = new ProductBarcodeWidget((new ProductViewTransfer())->setSku(static::SKU));

        // Assert
        $this->assertSame('barcode-code', $productBarcodeWidget->getParameters()['barcodeResponseTransfer']->getCode());
    }

    protected function createProductBarcodeClientMock(): ProductBarcodeWidgetToProductBarcodeClientInterface
    {
        $productBarcodeClientMock = $this->createMock(ProductBarcodeWidgetToProductBarcodeClientInterface::class);
        $productBarcodeClientMock->expects($this->once())
            ->method('generateBarcodeBySku')
            ->with(static::SKU)
            ->willReturn((new BarcodeResponseTransfer())->setCode('barcode-code')->setEncoding('data:image/png;base64'));

        return $productBarcodeClientMock;
    }
}
