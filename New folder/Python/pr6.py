#create a variables
a,b=[int(i) for i in input("enter valu for two variables  a and b: ").split()]

#display memory addresses
print("\n memory location of a: ",id(a))
print("\n memory location of b: ",id(b))

#identity operators comparisons
if a is b:
    print("\n both object are same(a is b)")
else:
    print("\n both object are not same(a is not b)")