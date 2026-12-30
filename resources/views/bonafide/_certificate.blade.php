{{--
    Marwadi University style Bonafide Certificate.
    Expects: $name, $enrollment, $course, $session, $date
--}}
@once
<style>
    .bcert{position:relative;container-type:inline-size;width:100%;aspect-ratio:3/2;background:#fff;
           font-family:Cambria,"Times New Roman",Georgia,serif;color:#1b1b1b;overflow:hidden;
           -webkit-print-color-adjust:exact;print-color-adjust:exact}
    .bcert-bg{position:absolute;inset:0;width:100%;height:100%;display:block}
    .bcert .ln{position:absolute;left:8.2cqw;font-size:2.2cqw;line-height:3.78cqw;white-space:nowrap}
    .bcert .ln .pos{position:absolute;top:0;white-space:nowrap}
    .bcert .fill{position:absolute;top:0;display:block;height:3cqw;line-height:3.78cqw;border-bottom:.12cqw solid #222;
                 text-align:center;font-weight:700;font-size:2.4cqw;white-space:nowrap}
    .bcert .l1{top:24.8cqw}  .bcert .l2{top:28.7cqw}  .bcert .l3{top:32.5cqw}
    .bcert .l4{top:36.2cqw}  .bcert .l5{top:40.95cqw}
    .bcert-foot{position:absolute;left:8.4cqw;top:48.6cqw;font-size:2.2cqw;line-height:2.8cqw}
</style>
@endonce

<div class="bcert">
    <img class="bcert-bg" src="{{ asset('images/bonafide-template.png') }}" alt="">

    <div class="ln l1">This is to certify that Mr./Ms.
        <span class="fill" style="left:30.2cqw;width:53.7cqw" id="c-name">{{ $name }}</span></div>

    <div class="ln l2">Enrollment No.
        <span class="fill" style="left:16.7cqw;width:31.4cqw" id="c-enroll">{{ $enrollment }}</span>
        <span class="pos" style="left:49cqw">is a bonafide student of</span></div>

    <div class="ln l3">Marwadi University, Rajkot, pursuing
        <b class="pos" style="left:39.5cqw" id="c-course">{{ $course }}</b></div>

    <div class="ln l4">in the Academic Session <b id="c-session">{{ $session }}</b>.</div>

    <div class="ln l5">This certificate is issued for the purpose of official reference and personal record.</div>

    <div class="bcert-foot">
        <div>Date: <span id="c-date">{{ $date }}</span></div>
        <div>Place: Rajkot</div>
    </div>
</div>
