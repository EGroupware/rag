<?php
/**
 * EGroupware RAG: Test Embedding::search2criteria() clears criteria on invalid fulltext syntax
 *
 * @link http://www.egroupware.org
 * @package rag
 * @license http://opensource.org/licenses/gpl-license.php GPL - GNU General Public License
 */

namespace EGroupware\Rag;

use EGroupware\Api;

require_once realpath(__DIR__.'/../../api/tests/LoggedInTest.php');

class EmbeddingSearch2CriteriaInvalidSyntaxTest extends Api\LoggedInTest
{
	public function testCriteriaIsClearedOnInvalidFulltextSyntax()
	{
		$criteria = 'fulltext:test +';
		$order_by = null;
		$extra_cols = null;
		$filter = [];

		$result = Embedding::search2criteria('addressbook', $criteria, $order_by, $extra_cols, $filter);

		$this->assertTrue($result);
		$this->assertNull($criteria, 'criteria must be cleared on invalid syntax, same as on a successful search');
	}
}
