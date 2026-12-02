<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Small view helpers shared by the public site and the CMS.
 */

if ( ! function_exists('asset_url'))
{
	/** URL of a file under the document root, with a cache-busting version. */
	function asset_url($path)
	{
		$path = ltrim((string) $path, '/');
		$file = FCPATH.$path;
		$v = is_file($file) ? '?v='.filemtime($file) : '';
		return base_url().$path.$v;
	}
}

if ( ! function_exists('icon'))
{
	/** Inline reference to a symbol in images/icons.svg (decorative by default). */
	function icon($name, $class = '')
	{
		static $sprite = NULL;
		if ($sprite === NULL)
		{
			$sprite = asset_url('images/icons.svg');
		}
		return '<svg class="icon'.($class !== '' ? ' '.html_escape($class) : '').'" aria-hidden="true" focusable="false">'
			.'<use href="'.html_escape($sprite).'#'.html_escape($name).'"></use></svg>';
	}
}

if ( ! function_exists('csrf_field'))
{
	/** Hidden CSRF input for a form. */
	function csrf_field()
	{
		$CI =& get_instance();
		return '<input type="hidden" name="'.html_escape($CI->security->get_csrf_token_name())
			.'" value="'.html_escape($CI->security->get_csrf_hash()).'">';
	}
}

if ( ! function_exists('safe_link'))
{
	/** Only http(s) links are rendered as links; anything else falls back. */
	function safe_link($url, $fallback = '#')
	{
		$url = trim((string) $url);
		return preg_match('#^https?://#i', $url) ? $url : $fallback;
	}
}

if ( ! function_exists('page_number'))
{
	/** Current ?page= value, clamped to 1..$pages. */
	function page_number($pages)
	{
		$CI =& get_instance();
		$page = (int) $CI->input->get('page');
		return max(1, min(max(1, (int) $pages), $page));
	}
}

if ( ! function_exists('pagination'))
{
	/** Accessible pagination links (?page=N) for a list page. */
	function pagination($page, $pages, $url)
	{
		$page = (int) $page;
		$pages = (int) $pages;
		if ($pages <= 1)
		{
			return '';
		}
		$link = function ($n) use ($url) {
			return html_escape($url.($n > 1 ? '?page='.$n : ''));
		};
		$out = '<nav class="pagination" aria-label="Pagination"><ul>';
		$out .= $page > 1
			? '<li><a class="pagination__step" href="'.$link($page - 1).'" rel="prev">'.icon('chevron-left').'<span>Previous</span></a></li>'
			: '<li><span class="pagination__step is-disabled" aria-disabled="true">'.icon('chevron-left').'<span>Previous</span></span></li>';
		for ($n = 1; $n <= $pages; $n++)
		{
			$out .= $n === $page
				? '<li><span class="pagination__num is-current" aria-current="page">'.$n.'</span></li>'
				: '<li><a class="pagination__num" href="'.$link($n).'">'.$n.'</a></li>';
		}
		$out .= $page < $pages
			? '<li><a class="pagination__step" href="'.$link($page + 1).'" rel="next"><span>Next</span>'.icon('chevron-right').'</a></li>'
			: '<li><span class="pagination__step is-disabled" aria-disabled="true"><span>Next</span>'.icon('chevron-right').'</span></li>';
		return $out.'</ul></nav>';
	}
}
