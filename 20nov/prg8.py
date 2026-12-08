try:
  t=(1,2,3,4,5)
  
  t.add(77)
  print(t)
except AttributeError:
  print("tuple is immutable")
else:
  a=list(t)
  a.append(55)
  t=tuple(a)
  print(t)
finally:
  print("prg end here")