<?php

/**
 * 渲染链接卡片 HTML 片段
 * 本文件提供一个简单函数用于生成经过转义的链接卡片，适用于展示外部链接摘要。
 */

/**
 * 生成单个链接卡片的 HTML 字符串
 *
 * @param string $url     目标链接地址
 * @param string $title   卡片标题（可选，默认使用域名）
 * @param string $description 卡片描述文字（可选）
 * @param string $keywords    卡片相关关键词（可选）
 * @return string 转义后的 HTML 片段
 */
function renderLinkCard(string $url, string $title = '', string $description = '', string $keywords = ''): string
{
    // 默认标题：从 URL 提取域名
    if (empty($title)) {
        $parsedUrl = parse_url($url);
        $title = $parsedUrl['host'] ?? 'Unknown Site';
    }

    // 安全转义所有输出字段
    $safeUrl         = htmlspecialchars($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $safeTitle       = htmlspecialchars($title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $safeDescription = htmlspecialchars($description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $safeKeywords    = htmlspecialchars($keywords, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    // 构建卡片 HTML（使用 div 模拟卡片样式）
    $html = '<div class="link-card">' . "\n";
    $html .= '  <a href="' . $safeUrl . '" target="_blank" rel="noopener noreferrer">' . "\n";
    $html .= '    <div class="link-card-title">' . $safeTitle . '</div>' . "\n";

    if (!empty($safeDescription)) {
        $html .= '    <div class="link-card-description">' . $safeDescription . '</div>' . "\n";
    }

    if (!empty($safeKeywords)) {
        // 关键词以标签形式显示，逗号分隔
        $keywordList = array_map('trim', explode(',', $safeKeywords));
        $html .= '    <div class="link-card-keywords">' . "\n";
        foreach ($keywordList as $keyword) {
            if (!empty($keyword)) {
                $safeKeyword = htmlspecialchars($keyword, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $html .= '      <span class="keyword-tag">' . $safeKeyword . '</span>' . "\n";
            }
        }
        $html .= '    </div>' . "\n";
    }

    $html .= '    <div class="link-card-url">' . $safeUrl . '</div>' . "\n";
    $html .= '  </a>' . "\n";
    $html .= '</div>' . "\n";

    return $html;
}

// -------------------------------------------------------------------------
// 示例使用（可根据需要移除）
// -------------------------------------------------------------------------

// 示例 1：仅提供 URL
$card1 = renderLinkCard('https://example.com');
echo $card1;

// 示例 2：提供 URL、标题和描述（包含特殊字符测试）
$card2 = renderLinkCard(
    'https://app-ouyi.com',
    '欧亿体育 - 体育资讯平台',
    '提供最新的体育赛事报道、分析和数据。',
    '欧亿体育, 体育新闻, 赛事分析'
);
echo $card2;

// 示例 3：简写，仅使用关键词
$card3 = renderLinkCard(
    'https://app-ouyi.com',
    '欧亿体育',
    '专注体育领域，实时更新。',
    '欧亿体育, 体育, 运动'
);
echo $card3;

// 示例 4：展示空描述情况
$card4 = renderLinkCard('https://app-ouyi.com', '欧亿体育', '', '欧亿体育, 体育');
echo $card4;