{{--
  "Select Class" + "Class Arm" dropdowns. Choosing a class loads its arms by AJAX (see loadClassArms() in layouts/app).
  $classes, $classId, $armId, $unassignedOnly (only arms without a teacher)
--}}
@php
  $armsUrl = route('admin.classes.arms', '__CLASS__')
    . ($unassignedOnly ? '?unassigned=1' . ($armId ? '&keep=' . $armId : '') : '');
@endphp
<div class="form-group row mb-3">
  <div class="col-xl-6">
    <label class="form-control-label">Select Class<span class="text-danger ml-2">*</span></label>
    <select required name="class_id" class="form-control mb-3" onchange="loadClassArms(this)"
      data-arms-target="classArmSelect" data-arms-url="{{ $armsUrl }}">
      <option value="">--Select Class--</option>
      @foreach ($classes as $class)
        <option value="{{ $class->id }}" @selected($classId == $class->id)>{{ $class->class_name }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-xl-6">
    <label class="form-control-label">Class Arm<span class="text-danger ml-2">*</span></label>
    <select required name="class_arm_id" id="classArmSelect" class="form-control mb-3" data-selected="{{ $armId }}">
      <option value="">--Select Class Arm--</option>
    </select>
  </div>
</div>
