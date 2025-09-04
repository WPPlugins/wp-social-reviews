<span class="wpsr-review-date" itemprop="datePublished">
     <?php
     $date = new \DateTime($review_time);
     echo $date->format($format);
     ?>
</span>