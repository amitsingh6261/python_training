def print_pattern():
    indentation = [0, 1, 2, 4, 5, 7, 8]

    for row in range(7):
        count = 8 - row
        if row % 2 == 0:
            numbers = range(1, count + 1)
        else:
            numbers = range(count, 0, -1)

        print(" " * indentation[row] + " ".join(str(number) for number in numbers))


print_pattern()